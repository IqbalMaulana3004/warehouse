<?php

namespace App\Http\Controllers;

use App\Models\Defect;
use App\Models\Inbound;
use App\Models\Warehouse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class InboundController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'item_id'       => ['required', 'exists:items,id'],
            'inbound_date'  => ['required', 'date'],
            'qty'           => ['required', 'integer', 'min:1'],
            'device_status' => ['required', 'in:Ready,Penarikan,Broken'],
            'batch'         => ['nullable', 'string', 'max:50'],
            'no_box'        => ['nullable', 'string', 'max:50'],
            'sn_msisdn'     => ['nullable', 'string', 'max:100'],
            'imei_iccid'    => ['nullable', 'string', 'max:100'],
            'anydesk'       => ['nullable', 'string', 'max:50'],
            'remarks'       => ['nullable', 'string', 'max:1000'],
        ]);

        $isBroken = $validated['device_status'] === 'Broken';

        $sn = trim((string) ($validated['sn_msisdn'] ?? ''));
        $imei = trim((string) ($validated['imei_iccid'] ?? ''));

        if ($sn !== '' && $sn !== '-') {
            $normSn = strtoupper($sn);

            $dupInboundSn = Inbound::where('remaining_qty', '>', 0)
                ->whereRaw('UPPER(TRIM(sn_msisdn)) = ?', [$normSn])
                ->exists();

            $dupDefectSn = Defect::where('remaining_qty', '>', 0)
                ->whereRaw('UPPER(TRIM(serial_number)) = ?', [$normSn])
                ->exists();

            if ($dupInboundSn || $dupDefectSn) {
                return back()
                    ->withInput()
                    ->with('error', "Gagal menyimpan: SN / MSISDN \"{$sn}\" sudah ada di dalam tabel stok gudang (Inbound/Defect).");
            }
        }

        if ($imei !== '' && $imei !== '-') {
            $normImei = strtoupper($imei);

            $dupInboundImei = Inbound::where('remaining_qty', '>', 0)
                ->whereRaw('UPPER(TRIM(imei_iccid)) = ?', [$normImei])
                ->exists();

            if ($dupInboundImei) {
                return back()
                    ->withInput()
                    ->with('error', "Gagal menyimpan: IMEI / ICCID \"{$imei}\" sudah ada di dalam tabel Inbound.");
            }
        }

        DB::transaction(function () use ($validated, $isBroken) {
            $inbound = Inbound::create([
                'item_id'       => $validated['item_id'],
                'inbound_date'  => $validated['inbound_date'],
                'qty'           => $validated['qty'],
                // Jika langsung Broken, sisa aktif dipindah ke tabel defects agar tidak dobel di pilihan Outbound
                'remaining_qty' => $isBroken ? 0 : $validated['qty'],
                'device_status' => $validated['device_status'],
                'batch'         => $validated['batch'] ?? null,
                'no_box'        => $validated['no_box'] ?? null,
                'sn_msisdn'     => $validated['sn_msisdn'] ?? null,
                'imei_iccid'    => $validated['imei_iccid'] ?? null,
                'location'      => 'Inbound',
                'anydesk'       => $validated['anydesk'] ?? null,
                'remarks'       => $validated['remarks'] ?? null,
            ]);

            if ($isBroken) {
                $noDoc = $this->generateDefectDoc($validated['inbound_date']);

                Defect::create([
                    'item_id'       => $inbound->item_id,
                    'inbound_id'    => $inbound->id,
                    'defect_date'   => $validated['inbound_date'],
                    'no_doc'        => $noDoc,
                    'qty'           => $validated['qty'],
                    'remaining_qty' => $validated['qty'],
                    'serial_number' => $validated['sn_msisdn'] ?? null,
                    'device_status' => 'Broken',
                    'location'      => 'Defect',
                    'remarks'       => $validated['remarks'] ?? 'Masuk dari Inbound (Broken)',
                ]);
            }
        });

        $redirectTab = $isBroken ? 'defect' : 'inbound';
        $message = $isBroken
            ? 'Inbound berstatus Broken otomatis dimasukkan ke daftar Defect.'
            : 'Inbound berhasil dicatat.';

        return redirect()->route('stock.index', ['tab' => $redirectTab])->with('success', $message);
    }

    public function destroy(Inbound $inbound)
    {
        if ($inbound->device_status !== 'Broken' && $inbound->remaining_qty < $inbound->qty) {
            return redirect()
                ->route('stock.index', ['tab' => 'inbound'])
                ->with('error', 'Inbound tidak dapat dihapus karena sebagian/seluruhnya sudah keluar ke Outbound atau Defect.');
        }

        $inbound->delete();

        return redirect()->route('stock.index', ['tab' => 'inbound'])->with('success', 'Data Inbound berhasil dihapus.');
    }

    private function generateDefectDoc(string $date): string
    {
        $docCode = Warehouse::first()?->doc_code ?? 'WHBJM';
        $month = (int) date('n', strtotime($date));
        $year = date('Y', strtotime($date));
        $seq = (int) (Defect::max('id') ?? 0) + 1;

        do {
            $noDoc = "{$seq}/DEF-EFDOPS-{$docCode}/{$month}/{$year}";
            $seq++;
        } while (Defect::where('no_doc', $noDoc)->exists());

        return $noDoc;
    }
}   