<?php

namespace App\Http\Controllers;

use App\Models\Bastb;
use App\Models\Defect;
use App\Models\Inbound;
use App\Models\Outbound;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OutboundController extends Controller
{
    public function store(Request $request)
    {
        $request->merge([
            'bastb_no' => strtoupper(trim((string) $request->bastb_no)),
            'city'     => strtoupper(trim((string) $request->city)),
        ]);

        $validated = $request->validate([
            'source'        => ['required', 'regex:/^(inbound|defect):\d+$/'],
            'outbound_date' => ['required', 'date'],
            'qty'           => ['required', 'integer', 'min:1'],
            'sn_msisdn'     => ['nullable', 'string', 'max:100'],
            'anydesk'       => ['nullable', 'string', 'max:50'],
            'bastb_no'      => ['required', 'string', 'max:50'],
            'project_id'    => ['nullable', 'string', 'max:50'],
            'to_lokal'      => ['required', 'string', 'max:100'],
            'shipper'       => ['nullable', 'string', 'max:100'],
            'no_resi'       => ['nullable', 'string', 'max:100'],
            'city'          => ['required', 'string', 'max:100'],
        ]);

        [$sourceType, $sourceId] = explode(':', $validated['source']);
        $sourceId = (int) $sourceId;

        DB::transaction(function () use ($validated, $sourceType, $sourceId) {
            $sourceModel = $sourceType === 'inbound'
                ? Inbound::lockForUpdate()->findOrFail($sourceId)
                : Defect::lockForUpdate()->findOrFail($sourceId);

            if ($sourceModel->remaining_qty < $validated['qty']) {
                throw ValidationException::withMessages([
                    'qty' => "Stok pada sumber {$sourceType} tidak mencukupi (tersisa: {$sourceModel->remaining_qty}).",
                ]);
            }

            // Kurangi sisa gudang di Inbound/Defect (jika jadi 0, otomatis hilang dari daftar Inbound/Defect)
            $sourceModel->decrement('remaining_qty', $validated['qty']);

            $bastb = Bastb::firstOrCreate(
                ['bastb_no' => $validated['bastb_no']],
                [
                    'bastb_date' => $validated['outbound_date'],
                    'project_id' => $validated['project_id'] ?? null,
                    'to_lokal'   => $validated['to_lokal'],
                    'shipper'    => $validated['shipper'] ?? null,
                    'no_resi'    => $validated['no_resi'] ?? null,
                    'city'       => $validated['city'],
                ]
            );

            $defaultSn = $sourceType === 'inbound' ? $sourceModel->sn_msisdn : $sourceModel->serial_number;

            Outbound::create([
                'bastb_id'      => $bastb->id,
                'item_id'       => $sourceModel->item_id,
                'source_type'   => $sourceType,
                'source_id'     => $sourceModel->id,
                'outbound_date' => $validated['outbound_date'],
                'qty'           => $validated['qty'],
                'sn_msisdn'     => $validated['sn_msisdn'] ?: $defaultSn,
                'anydesk'       => $validated['anydesk'] ?: ($sourceModel->anydesk ?? null),
                'location'      => 'Outbound',
            ]);
        });

        return redirect()->route('stock.index', ['tab' => 'outbound'])->with('success', 'Outbound & BASTB berhasil dicatat.');
    }

    public function destroy(Outbound $outbound)
    {
        DB::transaction(function () use ($outbound) {
            // Kembalikan stok ke Inbound/Defect asal jika Outbound dibatalkan/dihapus
            if ($outbound->source_type === 'inbound' && $outbound->source_id) {
                Inbound::where('id', $outbound->source_id)->increment('remaining_qty', $outbound->qty);
            } elseif ($outbound->source_type === 'defect' && $outbound->source_id) {
                Defect::where('id', $outbound->source_id)->increment('remaining_qty', $outbound->qty);
            }

            $bastb = $outbound->bastb;
            $outbound->delete();

            if ($bastb && !$bastb->outbounds()->exists()) {
                $bastb->delete();
            }
        });

        return redirect()->route('stock.index', ['tab' => 'outbound'])->with('success', 'Data Outbound dihapus dan stok dikembalikan ke gudang.');
    }
}