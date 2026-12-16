<?php

namespace App\Http\Controllers;

use App\Models\Bastb;
use App\Models\Defect;
use App\Models\Inbound;
use App\Models\Item;
use App\Models\Outbound;
use App\Models\StockOpname;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockController extends Controller
{
    public function index(Request $request)
    {
        $tab = $request->get('tab', 'inbound');
        if (!in_array($tab, ['inbound', 'outbound', 'defect', 'opname'], true)) {
            $tab = 'inbound';
        }

        $q = trim((string) $request->q);
        $bastbId = $request->bastb_id;
        $periode = trim((string) $request->periode);

        $items = Item::orderBy('code_id')->get();
        $bastbList = Bastb::orderByDesc('bastb_date')->orderByDesc('id')->get();

        $availableInboundSources = Inbound::with('item')
            ->where('remaining_qty', '>', 0)
            ->orderByDesc('inbound_date')
            ->orderByDesc('id')
            ->get();

        $availableDefectSources = Defect::with('item')
            ->where('remaining_qty', '>', 0)
            ->orderByDesc('defect_date')
            ->orderByDesc('id')
            ->get();

        $inbounds = collect();
        $outbounds = collect();
        $defects = collect();
        $opnames = collect();
        $warehouseOpnameItems = collect();
        $periodeList = collect();

        if ($tab === 'inbound') {
            $inbounds = Inbound::with('item')
                ->where('remaining_qty', '>', 0)
                ->when($q !== '', function ($query) use ($q) {
                    $query->where(function ($sub) use ($q) {
                        $sub->where('sn_msisdn', 'like', "%{$q}%")
                            ->orWhere('imei_iccid', 'like', "%{$q}%")
                            ->orWhereHas('item', fn ($i) => $i->where('code_id', 'like', "%{$q}%")->orWhere('description', 'like', "%{$q}%"));
                    });
                })
                ->orderByDesc('inbound_date')
                ->orderByDesc('id')
                ->get();
        } elseif ($tab === 'outbound') {
            $outbounds = Outbound::with(['item', 'bastb'])
                ->when($bastbId, fn ($query) => $query->where('bastb_id', $bastbId))
                ->when($q !== '', function ($query) use ($q) {
                    $query->where(function ($sub) use ($q) {
                        $sub->where('sn_msisdn', 'like', "%{$q}%")
                            ->orWhereHas('item', fn ($i) => $i->where('code_id', 'like', "%{$q}%")->orWhere('description', 'like', "%{$q}%"))
                            ->orWhereHas('bastb', fn ($b) => $b->where('bastb_no', 'like', "%{$q}%")->orWhere('to_lokal', 'like', "%{$q}%")->orWhere('project_id', 'like', "%{$q}%"));
                    });
                })
                ->orderByDesc('outbound_date')
                ->orderByDesc('id')
                ->get();
        } elseif ($tab === 'defect') {
            $defects = Defect::with('item')
                ->where('remaining_qty', '>', 0)
                ->when($q !== '', function ($query) use ($q) {
                    $query->where(function ($sub) use ($q) {
                        $sub->where('no_doc', 'like', "%{$q}%")
                            ->orWhere('serial_number', 'like', "%{$q}%")
                            ->orWhereHas('item', fn ($i) => $i->where('code_id', 'like', "%{$q}%")->orWhere('description', 'like', "%{$q}%"));
                    });
                })
                ->orderByDesc('defect_date')
                ->orderByDesc('id')
                ->get();
        } else {
            // Gabungan otomatis seluruh barang Inbound + Defect yang ada di gudang
            $inboundRows = $availableInboundSources->map(fn ($row) => (object) [
                'source_type' => 'inbound',
                'code_id'     => $row->item->code_id ?? '-',
                'description' => $row->item->description ?? '-',
                'sn_msisdn'   => $row->sn_msisdn,
                'imei_iccid'  => $row->imei_iccid,
                'qty'         => $row->remaining_qty,
                'status'      => $row->device_status,
            ]);

            $defectRows = $availableDefectSources->map(fn ($row) => (object) [
                'source_type' => 'defect',
                'code_id'     => $row->item->code_id ?? '-',
                'description' => $row->item->description ?? '-',
                'sn_msisdn'   => $row->serial_number,
                'imei_iccid'  => null,
                'qty'         => $row->remaining_qty,
                'status'      => 'Broken',
            ]);

            $warehouseOpnameItems = $inboundRows
                ->concat($defectRows)
                ->when($q !== '', function ($collection) use ($q) {
                    $needle = mb_strtolower($q);
                    return $collection->filter(function ($r) use ($needle) {
                        return str_contains(mb_strtolower((string) $r->code_id), $needle)
                            || str_contains(mb_strtolower((string) $r->description), $needle)
                            || str_contains(mb_strtolower((string) $r->sn_msisdn), $needle);
                    });
                })
                ->values();

            $periodeList = StockOpname::select('periode')
                ->distinct()
                ->orderBy('periode')
                ->pluck('periode');

            $opnames = StockOpname::with('item')
                ->when($periode !== '', fn ($query) => $query->where('periode', $periode))
                ->when($q !== '', function ($query) use ($q) {
                    $query->where(function ($sub) use ($q) {
                        $sub->where('sn_msisdn', 'like', "%{$q}%")
                            ->orWhere('pic', 'like', "%{$q}%")
                            ->orWhere('periode', 'like', "%{$q}%")
                            ->orWhereHas('item', fn ($i) => $i->where('code_id', 'like', "%{$q}%")->orWhere('description', 'like', "%{$q}%"));
                    });
                })
                ->orderByDesc('opname_date')
                ->orderByDesc('id')
                ->get();
        }

        return view('inventori.stok', compact(
            'tab',
            'items',
            'bastbList',
            'availableInboundSources',
            'availableDefectSources',
            'inbounds',
            'outbounds',
            'defects',
            'opnames',
            'warehouseOpnameItems',
            'periodeList'
        ));
    }

    public function syncOpname(Request $request)
    {
        $validated = $request->validate([
            'opname_date' => ['required', 'date'],
            'periode'     => ['required', 'string', 'max:30'],
            'pic'         => ['required', 'string', 'max:100'],
            'lokasi_wh'   => ['required', 'string', 'max:100'],
            'pass_email'  => ['nullable', 'string', 'max:150'],
        ]);

        $count = DB::transaction(function () use ($validated) {
            $totalSynced = 0;

            $inbounds = Inbound::where('remaining_qty', '>', 0)->get();
            foreach ($inbounds as $ib) {
                StockOpname::updateOrCreate(
                    [
                        'periode'     => $validated['periode'],
                        'source_type' => 'inbound',
                        'source_id'   => $ib->id,
                    ],
                    [
                        'item_id'     => $ib->item_id,
                        'sn_msisdn'   => $ib->sn_msisdn,
                        'imei_iccid'  => $ib->imei_iccid,
                        'qty'         => $ib->remaining_qty,
                        'status'      => $ib->device_status,
                        'pass_email'  => $validated['pass_email'] ?? null,
                        'pic'         => $validated['pic'],
                        'lokasi_wh'   => $validated['lokasi_wh'],
                        'opname_date' => $validated['opname_date'],
                        'keterangan'  => $ib->remarks ?: '-',
                    ]
                );
                $totalSynced++;
            }

            $defects = Defect::where('remaining_qty', '>', 0)->get();
            foreach ($defects as $df) {
                StockOpname::updateOrCreate(
                    [
                        'periode'     => $validated['periode'],
                        'source_type' => 'defect',
                        'source_id'   => $df->id,
                    ],
                    [
                        'item_id'     => $df->item_id,
                        'sn_msisdn'   => $df->serial_number,
                        'imei_iccid'  => null,
                        'qty'         => $df->remaining_qty,
                        'status'      => 'Broken',
                        'pass_email'  => $validated['pass_email'] ?? null,
                        'pic'         => $validated['pic'],
                        'lokasi_wh'   => $validated['lokasi_wh'],
                        'opname_date' => $validated['opname_date'],
                        'keterangan'  => $df->device_status . ($df->remarks ? " ({$df->remarks})" : ''),
                    ]
                );
                $totalSynced++;
            }

            return $totalSynced;
        });

        return redirect()
            ->route('stock.index', ['tab' => 'opname', 'periode' => $validated['periode']])
            ->with('success', "Berhasil menyimpan {$count} data barang (Inbound + Defect) ke Stock Opname periode {$validated['periode']}.");
    }

    public function storeOpname(Request $request)
    {
        $validated = $request->validate([
            'item_id'     => ['required', 'exists:items,id'],
            'opname_date' => ['required', 'date'],
            'periode'     => ['required', 'string', 'max:30'],
            'qty'         => ['required', 'integer', 'min:1'],
            'status'      => ['required', 'string', 'max:30'],
            'sn_msisdn'   => ['nullable', 'string', 'max:100'],
            'imei_iccid'  => ['nullable', 'string', 'max:100'],
            'pass_email'  => ['nullable', 'string', 'max:150'],
            'pic'         => ['required', 'string', 'max:100'],
            'lokasi_wh'   => ['required', 'string', 'max:100'],
            'keterangan'  => ['nullable', 'string', 'max:500'],
        ]);

        $validated['source_type'] = 'manual';

        StockOpname::create($validated);

        return redirect()->route('stock.index', ['tab' => 'opname'])->with('success', 'Data Stock Opname berhasil disimpan.');
    }

    public function updateOpname(Request $request, StockOpname $opname)
    {
        $validated = $request->validate([
            'opname_date' => ['required', 'date'],
            'periode'     => ['required', 'string', 'max:30'],
            'qty'         => ['required', 'integer', 'min:1'],
            'status'      => ['required', 'string', 'max:30'],
            'pic'         => ['required', 'string', 'max:100'],
            'lokasi_wh'   => ['required', 'string', 'max:100'],
            'pass_email'  => ['nullable', 'string', 'max:150'],
            'keterangan'  => ['nullable', 'string', 'max:500'],
        ]);

        $opname->update($validated);

        return redirect()
            ->route('stock.index', ['tab' => 'opname', 'periode' => $validated['periode']])
            ->with('success', 'Data Stock Opname berhasil diperbarui.');
    }

    public function destroyOpname(StockOpname $opname)
    {
        $opname->delete();

        return redirect()->route('stock.index', ['tab' => 'opname'])->with('success', 'Data Stock Opname berhasil dihapus.');
    }
}