<?php

namespace App\Http\Controllers;

use App\Models\Bastb;
use App\Models\Inbound;
use App\Models\Outbound;
use App\Models\StockOpname;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $inboundAgg = DB::table('inbounds')
            ->selectRaw('item_id, COALESCE(SUM(remaining_qty), 0) as inbound_active')
            ->groupBy('item_id');

        $outboundAgg = DB::table('outbounds')
            ->selectRaw('item_id, COALESCE(SUM(qty), 0) as outbound_qty')
            ->groupBy('item_id');

        $defectAgg = DB::table('defects')
            ->selectRaw('item_id, COALESCE(SUM(remaining_qty), 0) as defect_active')
            ->groupBy('item_id');

        $masterRows = DB::table('items')
            ->leftJoin('categories', 'items.category_id', '=', 'categories.id')
            ->leftJoinSub($inboundAgg, 'inb', 'items.id', '=', 'inb.item_id')
            ->leftJoinSub($outboundAgg, 'outb', 'items.id', '=', 'outb.item_id')
            ->leftJoinSub($defectAgg, 'def', 'items.id', '=', 'def.item_id')
            ->selectRaw('
                items.id,
                items.code_id,
                items.description,
                items.min_stock,
                COALESCE(categories.name, "Tanpa Kategori") as category_name,
                COALESCE(inb.inbound_active, 0) as inbound_active,
                COALESCE(outb.outbound_qty, 0) as outbound_qty,
                COALESCE(def.defect_active, 0) as defect_active,
                (items.opening_stock + COALESCE(inb.inbound_active, 0) - items.transfer_qty) as total
            ')
            ->orderBy('items.code_id')
            ->get();

        // 4 KPI Utama
        $totalItems         = $masterRows->count();
        $totalAvailable     = (int) $masterRows->sum('total');
        $totalInboundActive = (int) $masterRows->sum('inbound_active');
        $totalOutbound      = (int) Outbound::sum('qty');
        $totalBastbDocs     = Bastb::count();
        $totalDefectActive  = (int) $masterRows->sum('defect_active');

        // Barang dengan stok <= min_stock (prioritas tampil di dashboard)
        $lowStockItems = $masterRows
            ->filter(fn ($row) => (int) $row->total <= (int) $row->min_stock)
            ->sortBy('total')
            ->take(6)
            ->values();

        // Rekap per kategori
        $categorySummary = $masterRows
            ->groupBy('category_name')
            ->map(fn ($rows, $categoryName) => (object) [
                'category_name' => $categoryName,
                'total_inbound' => (int) $rows->sum('inbound_active'),
                'total_defect'  => (int) $rows->sum('defect_active'),
                'total_stock'   => (int) $rows->sum('total'),
            ])
            ->values();

        // 5 Dokumen BASTB Outbound Terbaru
        $recentBastbs = Bastb::withSum('outbounds', 'qty')
            ->orderByDesc('bastb_date')
            ->orderByDesc('id')
            ->limit(5)
            ->get();

        // 6 Inbound Aktif Terbaru di Gudang
        $recentInbounds = Inbound::with('item')
            ->where('remaining_qty', '>', 0)
            ->orderByDesc('inbound_date')
            ->orderByDesc('id')
            ->limit(6)
            ->get();

        // Ringkasan Stock Opname periode terbaru
        $latestPeriode = StockOpname::orderByDesc('opname_date')
            ->orderByDesc('id')
            ->value('periode');

        $opnameRows = $latestPeriode
            ? StockOpname::where('periode', $latestPeriode)->get()
            : collect();

        $opnameSummary = [
            'latest_periode' => $latestPeriode ?? '-',
            'total_rows'     => $opnameRows->count(),
            'matched_rows'   => $opnameRows->filter(fn ($r) => (int) $r->physical_qty === (int) $r->system_qty)->count(),
            'diff_rows'      => $opnameRows->filter(fn ($r) => (int) $r->physical_qty !== (int) $r->system_qty)->count(),
        ];

        return view('dashboard', compact(
            'totalItems',
            'totalAvailable',
            'totalInboundActive',
            'totalOutbound',
            'totalBastbDocs',
            'totalDefectActive',
            'lowStockItems',
            'categorySummary',
            'recentBastbs',
            'recentInbounds',
            'opnameSummary'
        ));
    }
}