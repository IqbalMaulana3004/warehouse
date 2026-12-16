<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Bastb;
use App\Models\Defect;
use App\Models\StockOpname;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $tab = $request->get('tab', 'master');
        if (!in_array($tab, ['master', 'outbound-bastb', 'defect', 'opname'], true)) {
            $tab = 'master';
        }

        $startDate = $request->start_date;
        $endDate = $request->end_date;
        $periode = trim((string) $request->periode);

        $masterItems = DB::table('v_master_stock')->orderBy('code_id')->get();

        $summary = [
            'total_items'    => $masterItems->count(),
            'total_inbound'  => (int) $masterItems->sum('inbound'),
            'total_outbound' => (int) $masterItems->sum('outbound'),
            'total_stock'    => (int) $masterItems->sum('total'),
        ];

        $bastbs = collect();
        $defects = collect();
        $opnames = collect();
        $periodeList = collect();

        if ($tab === 'outbound-bastb') {
            $bastbs = Bastb::withSum('outbounds', 'qty')
                ->when($startDate, fn ($q) => $q->whereDate('bastb_date', '>=', $startDate))
                ->when($endDate, fn ($q) => $q->whereDate('bastb_date', '<=', $endDate))
                ->orderByDesc('bastb_date')
                ->orderByDesc('id')
                ->get();
        } elseif ($tab === 'defect') {
            $defects = Defect::with('item')
                ->when($startDate, fn ($q) => $q->whereDate('defect_date', '>=', $startDate))
                ->when($endDate, fn ($q) => $q->whereDate('defect_date', '<=', $endDate))
                ->orderByDesc('defect_date')
                ->orderByDesc('id')
                ->get();
        } elseif ($tab === 'opname') {
            $periodeList = StockOpname::select('periode')
                ->distinct()
                ->orderBy('periode')
                ->pluck('periode');

            $opnames = StockOpname::with('item')
                ->when($periode !== '', fn ($q) => $q->where('periode', $periode))
                ->when($startDate, fn ($q) => $q->whereDate('opname_date', '>=', $startDate))
                ->when($endDate, fn ($q) => $q->whereDate('opname_date', '<=', $endDate))
                ->orderByDesc('opname_date')
                ->orderByDesc('id')
                ->get();
        }

        return view('laporan', compact(
            'tab',
            'summary',
            'masterItems',
            'bastbs',
            'defects',
            'opnames',
            'periodeList'
        ));
    }

    public function exportCsv(Request $request)
    {
        $tab = $request->get('tab', 'master');
        if (!in_array($tab, ['master', 'outbound-bastb', 'defect', 'opname'], true)) {
            $tab = 'master';
        }

        $startDate = $request->start_date;
        $endDate = $request->end_date;
        $periode = trim((string) $request->periode);
        $filename = "laporan-wh009-{$tab}-" . date('Ymd-His') . '.csv';

        $safe = static function ($value): string {
            $str = (string) ($value ?? '');
            return preg_match('/^[=+@]/', $str) ? "'{$str}" : $str;
        };

        return response()->streamDownload(function () use ($tab, $startDate, $endDate, $periode, $safe) {
            $handle = fopen('php://output', 'w');
            // UTF-8 BOM agar Excel langsung membaca karakter & kolom dengan rapi
            fwrite($handle, "\xEF\xBB\xBF");

            if ($tab === 'master') {
                fputcsv($handle, ['No', 'Code ID', 'Item Description', 'Kategori', 'Stock Awal', 'Inbound', 'Outbound', 'Defect', 'Transfer', 'Total Sisa']);
                $rows = DB::table('v_master_stock')->orderBy('code_id')->get();
                foreach ($rows as $idx => $r) {
                    fputcsv($handle, [
                        $idx + 1,
                        $safe($r->code_id),
                        $safe($r->description),
                        $safe($r->category_name),
                        $r->stock,
                        $r->inbound,
                        $r->outbound,
                        $r->defect,
                        $r->transfer,
                        $r->total,
                    ]);
                }
            } elseif ($tab === 'outbound-bastb') {
                fputcsv($handle, ['No', 'No. BASTB', 'Tanggal', 'Project ID', 'TO Lokal', 'Shipper', 'No. Resi', 'City', 'Total Unit']);
                $rows = Bastb::withSum('outbounds', 'qty')
                    ->when($startDate, fn ($q) => $q->whereDate('bastb_date', '>=', $startDate))
                    ->when($endDate, fn ($q) => $q->whereDate('bastb_date', '<=', $endDate))
                    ->orderByDesc('bastb_date')
                    ->get();
                foreach ($rows as $idx => $b) {
                    fputcsv($handle, [
                        $idx + 1,
                        $safe($b->bastb_no),
                        $b->bastb_date,
                        $safe($b->project_id ?: '-'),
                        $safe($b->to_lokal),
                        $safe($b->shipper ?: '-'),
                        $safe($b->no_resi ?: '-'),
                        $safe($b->city),
                        $b->outbounds_sum_qty ?? 0,
                    ]);
                }
            } elseif ($tab === 'defect') {
                fputcsv($handle, ['No', 'Tanggal', 'No. Doc', 'Code ID', 'Item Description', 'Qty Awal', 'Sisa di Gudang', 'Serial Number', 'Device Status']);
                $rows = Defect::with('item')
                    ->when($startDate, fn ($q) => $q->whereDate('defect_date', '>=', $startDate))
                    ->when($endDate, fn ($q) => $q->whereDate('defect_date', '<=', $endDate))
                    ->orderByDesc('defect_date')
                    ->get();
                foreach ($rows as $idx => $d) {
                    fputcsv($handle, [
                        $idx + 1,
                        $d->defect_date,
                        $safe($d->no_doc),
                        $safe($d->item->code_id ?? '-'),
                        $safe($d->item->description ?? '-'),
                        $d->qty,
                        $d->remaining_qty,
                        $safe($d->serial_number ?: '-'),
                        $safe($d->device_status),
                    ]);
                }
            } else {
                fputcsv($handle, ['No', 'Item', 'Sumber', 'SN / MSISDN', 'IMEI / ICCID', 'Qty', 'Status', 'PASS', 'PIC', 'Lokasi WH', 'Tanggal Opname', 'Periode', 'Keterangan']);
                $rows = StockOpname::with('item')
                    ->when($periode !== '', fn ($q) => $q->where('periode', $periode))
                    ->when($startDate, fn ($q) => $q->whereDate('opname_date', '>=', $startDate))
                    ->when($endDate, fn ($q) => $q->whereDate('opname_date', '<=', $endDate))
                    ->orderByDesc('opname_date')
                    ->get();
                foreach ($rows as $idx => $o) {
                    fputcsv($handle, [
                        $idx + 1,
                        $safe($o->item->description ?? '-'),
                        $safe($o->source_type ?? 'manual'),
                        $safe($o->sn_msisdn ?: '-'),
                        $safe($o->imei_iccid ?: '-'),
                        $o->qty,
                        $safe($o->status),
                        $safe($o->pass_email ?: '-'),
                        $safe($o->pic),
                        $safe($o->lokasi_wh),
                        $o->opname_date,
                        $safe($o->periode),
                        $safe($o->keterangan ?: '-'),
                    ]);
                }
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}