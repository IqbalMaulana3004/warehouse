<?php

namespace App\Http\Controllers;

use App\Models\Defect;
use App\Models\Inbound;
use App\Models\Warehouse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class DefectController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'inbound_id'    => ['nullable', 'exists:inbounds,id'],
            'item_id'       => ['required', 'exists:items,id'],
            'defect_date'   => ['required', 'date'],
            'qty'           => ['required', 'integer', 'min:1'],
            'serial_number' => ['nullable', 'string', 'max:100'],
            'device_status' => ['required', 'in:Mati Total,OS Bermasalah,Broken'],
            'remarks'       => ['nullable', 'string', 'max:1000'],
        ]);

        $sn = trim((string) ($validated['serial_number'] ?? ''));

        if ($sn !== '' && $sn !== '-') {
            $normSn = strtoupper($sn);

            $dupDefect = Defect::where('remaining_qty', '>', 0)
                ->whereRaw('UPPER(TRIM(serial_number)) = ?', [$normSn])
                ->exists();

            if ($dupDefect) {
                return back()
                    ->withInput()
                    ->with('error', "Gagal menyimpan: Barang dengan SN \"{$sn}\" sudah ada di dalam tabel Defect.");
            }

            // Jika input manual (tidak memilih dropdown Inbound), cek apakah SN sedang aktif di Inbound
            if (empty($validated['inbound_id'])) {
                $existsInInbound = Inbound::where('remaining_qty', '>', 0)
                    ->whereRaw('UPPER(TRIM(sn_msisdn)) = ?', [$normSn])
                    ->exists();

                if ($existsInInbound) {
                    return back()
                        ->withInput()
                        ->with('error', "SN \"{$sn}\" masih tercatat di tabel Inbound. Pilih barang tersebut lewat dropdown 'Ambil dari Barang Inbound' agar tidak dobel.");
                }
            }
        }
        
        $noDoc = DB::transaction(function () use ($validated) {
            $inbound = null;

            if (!empty($validated['inbound_id'])) {
                $inbound = Inbound::lockForUpdate()->findOrFail($validated['inbound_id']);
            } else {
                // Jika input manual, cari barang Inbound berstatus Ready yang cocok (utamakan SN sama)
                $sn = trim((string) ($validated['serial_number'] ?? ''));
                $inbound = Inbound::lockForUpdate()
                    ->where('item_id', $validated['item_id'])
                    ->where('device_status', 'Ready')
                    ->where('remaining_qty', '>=', $validated['qty'])
                    ->when($sn !== '', fn ($q) => $q->orderByRaw('CASE WHEN sn_msisdn = ? THEN 0 ELSE 1 END', [$sn]))
                    ->orderBy('inbound_date')
                    ->first();
            }

            if ($inbound) {
                if ($inbound->remaining_qty < $validated['qty']) {
                    throw ValidationException::withMessages([
                        'qty' => "Sisa stok Inbound tidak mencukupi untuk Defect (tersisa: {$inbound->remaining_qty}).",
                    ]);
                }

                $newRemaining = $inbound->remaining_qty - $validated['qty'];
                $inbound->remaining_qty = $newRemaining;

                // Jika barang Inbound berstatus Ready dan habis dipindah ke Defect, ubah statusnya menjadi Broken
                if ($inbound->device_status === 'Ready' && $newRemaining === 0) {
                    $inbound->device_status = 'Broken';
                }

                $inbound->save();
            }

            $docCode = Warehouse::first()?->doc_code ?? 'WHBJM';
            $month = (int) date('n', strtotime($validated['defect_date']));
            $year = date('Y', strtotime($validated['defect_date']));
            $seq = (int) (Defect::max('id') ?? 0) + 1;

            do {
                $generatedDoc = "{$seq}/DEF-EFDOPS-{$docCode}/{$month}/{$year}";
                $seq++;
            } while (Defect::where('no_doc', $generatedDoc)->exists());

            Defect::create([
                'item_id'       => $inbound ? $inbound->item_id : $validated['item_id'],
                'inbound_id'    => $inbound?->id,
                'defect_date'   => $validated['defect_date'],
                'no_doc'        => $generatedDoc,
                'qty'           => $validated['qty'],
                'remaining_qty' => $validated['qty'],
                'serial_number' => $validated['serial_number'] ?: $inbound?->sn_msisdn,
                'device_status' => $validated['device_status'],
                'location'      => 'Defect',
                'remarks'       => $validated['remarks'] ?? null,
            ]);

            return $generatedDoc;
        });

        return redirect()->route('stock.index', ['tab' => 'defect'])->with('success', "Defect berhasil dicatat ({$noDoc}).");
    }

    public function destroy(Defect $defect)
    {
        if ($defect->remaining_qty < $defect->qty) {
            return redirect()
                ->route('stock.index', ['tab' => 'defect'])
                ->with('error', 'Data Defect tidak dapat dihapus karena sudah keluar ke Outbound.');
        }

        DB::transaction(function () use ($defect) {
            if ($defect->inbound_id) {
                $inbound = Inbound::lockForUpdate()->find($defect->inbound_id);
                if ($inbound) {
                    $inbound->remaining_qty += $defect->qty;
                    if ($inbound->device_status === 'Broken') {
                        $inbound->device_status = 'Ready';
                    }
                    $inbound->save();
                }
            }

            $defect->delete();
        });

        return redirect()->route('stock.index', ['tab' => 'defect'])->with('success', 'Data Defect dihapus.');
    }
}