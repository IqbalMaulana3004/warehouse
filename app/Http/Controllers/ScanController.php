<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class ScanController extends Controller
{
    public function readPhoto(Request $request)
    {
        $request->validate([
            'image'       => ['required', 'image', 'max:6144'],
            'device_type' => ['required', 'in:auto,sunmi,simcard,hub'],
        ]);

        $apiKey = config('services.gemini.api_key') ?: env('GEMINI_API_KEY');
        if (!$apiKey) {
            return response()->json([
                'success' => false,
                'message' => 'GEMINI_API_KEY belum terbaca. Isi di .env lalu jalankan: php artisan config:clear',
            ], 500);
        }

        $file = $request->file('image');
        $mimeType = $file->getMimeType() ?: 'image/jpeg';
        $base64Image = base64_encode(file_get_contents($file->getRealPath()));
        $deviceType = $request->input('device_type', 'auto');

        $instruction = match ($deviceType) {
            'sunmi'   => 'Fokus membaca label perangkat EDC/POS Sunmi. Ekstrak Serial Number (SN / S/N) ke field sn_msisdn, dan kosongkan imei_iccid.',
            'simcard' => 'Fokus membaca label/kemasan SIM Card. Ekstrak Nomor HP/MSISDN (misal 08xx atau 628xx) ke field sn_msisdn, dan ekstrak nomor ICCID/CCID (18-22 digit diawali 89...) ke field imei_iccid.',
            'hub'     => 'Fokus membaca stiker Hub/Router/Modem. Ekstrak Serial Number (SN / S/N) ke field sn_msisdn, dan ekstrak nomor IMEI (15 digit) ke field imei_iccid.',
            default   => 'Deteksi apakah foto adalah EDC Sunmi (ambil SN ke sn_msisdn), SIM Card (Nomor ke sn_msisdn, ICCID/CCID ke imei_iccid), atau Hub/Modem (SN ke sn_msisdn, IMEI ke imei_iccid).',
        };

        $prompt = $instruction . ' Balas HANYA JSON valid dengan key: device_detected (sunmi|simcard|hub|other), sn_msisdn (string), imei_iccid (string), message (ringkasan singkat bahasa Indonesia). Jika tidak terbaca, isi "".';

        $models = $this->resolveCandidateModels($apiKey);
        $lastError = 'Semua model AI sedang sibuk.';
        $lastStatus = 503;

        foreach ($models as $modelName) {
            try {
                $endpoint = "https://generativelanguage.googleapis.com/v1beta/models/{$modelName}:generateContent";

                $response = Http::timeout(20)
                    ->withHeaders([
                        'x-goog-api-key' => $apiKey,
                        'Content-Type'   => 'application/json',
                    ])
                    ->post($endpoint, [
                        'contents' => [
                            [
                                'parts' => [
                                    [
                                        'inline_data' => [
                                            'mime_type' => $mimeType,
                                            'data'      => $base64Image,
                                        ],
                                    ],
                                    [
                                        'text' => $prompt,
                                    ],
                                ],
                            ],
                        ],
                        'generationConfig' => [
                            'responseMimeType' => 'application/json',
                        ],
                    ]);

                if ($response->successful()) {
                    Cache::put('gemini_working_vision_model', $modelName, now()->addHours(2));

                    $rawText = data_get($response->json(), 'candidates.0.content.parts.0.text', '{}');
                    $cleanJson = trim(preg_replace('/^```(?:json)?|```$/m', '', $rawText));
                    $parsed = json_decode($cleanJson, true) ?? [];

                    return response()->json([
                        'success'         => true,
                        'model'           => $modelName,
                        'device_detected' => $parsed['device_detected'] ?? 'other',
                        'sn_msisdn'       => trim((string) ($parsed['sn_msisdn'] ?? '')),
                        'imei_iccid'      => trim((string) ($parsed['imei_iccid'] ?? '')),
                        'message'         => $parsed['message'] ?? 'Foto berhasil dibaca.',
                    ]);
                }

                $lastStatus = $response->status();
                $lastError = data_get($response->json(), 'error.message', 'Error HTTP ' . $lastStatus);

                // Hapus cache jika model tersebut sedang 404/503/429 agar tidak terjebak di model sibuk
                if (Cache::get('gemini_working_vision_model') === $modelName) {
                    Cache::forget('gemini_working_vision_model');
                }

                // Hentikan hanya jika API Key / format request bermasalah (400, 401, 403)
                if (in_array($lastStatus, [400, 401, 403], true)) {
                    break;
                }

                // Untuk 503/429/404, lanjut coba model cadangan berikutnya
                usleep(300000);
            } catch (\Throwable $e) {
                $lastError = $e->getMessage();
            }
        }

        return response()->json([
            'success' => false,
            'message' => "Gagal memproses foto ({$lastStatus}): {$lastError}",
        ], $lastStatus >= 400 ? $lastStatus : 503);
    }

    private function resolveCandidateModels(string $apiKey): array
    {
        $priority = [
            'gemini-2.5-flash-lite',
            'gemini-2.5-flash',
            'gemini-flash-latest',
        ];

        $cached = Cache::get('gemini_working_vision_model');
        if (is_string($cached) && $cached !== '') {
            array_unshift($priority, $cached);
        }

        $discovered = [];
        try {
            $listResp = Http::timeout(8)
                ->withHeaders(['x-goog-api-key' => $apiKey])
                ->get('https://generativelanguage.googleapis.com/v1beta/models');

            if ($listResp->successful()) {
                foreach (data_get($listResp->json(), 'models', []) as $m) {
                    $name = str_replace('models/', '', (string) ($m['name'] ?? ''));
                    $methods = $m['supportedGenerationMethods'] ?? [];
                    $lower = strtolower($name);

                    if (
                        in_array('generateContent', $methods, true) &&
                        str_contains($lower, 'flash') &&
                        !str_contains($lower, 'tts') &&
                        !str_contains($lower, 'image') &&
                        !str_contains($lower, 'live') &&
                        !str_contains($lower, 'audio')
                    ) {
                        $discovered[] = $name;
                    }
                }
            }
        } catch (\Throwable $e) {
        }

        // Batasi maksimal 5 model teratas agar cepat dan tidak kena timeout PHP
        return array_slice(array_values(array_unique(array_merge($priority, $discovered))), 0, 5);
    }
}