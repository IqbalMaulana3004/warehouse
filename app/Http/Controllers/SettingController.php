<?php

namespace App\Http\Controllers;

use App\Models\Bastb;
use App\Models\Category;
use App\Models\Defect;
use App\Models\Inbound;
use App\Models\Item;
use App\Models\Outbound;
use App\Models\StockOpname;
use App\Models\Warehouse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class SettingController extends Controller
{
    public function index()
    {
        $warehouse = Warehouse::first() ?? new Warehouse([
            'code'              => 'WH 009',
            'doc_code'          => 'WHBJM',
            'name'              => 'Kota Banjarmasin',
            'manager_name'      => 'Iqbal Maulana',
            'address'           => '',
            'default_min_stock' => 5,
        ]);

        $stats = [
            'items'     => Item::count(),
            'inbounds'  => Inbound::where('remaining_qty', '>', 0)->count(),
            'outbounds' => Outbound::count(),
            'defects'   => Defect::where('remaining_qty', '>', 0)->count(),
            'opnames'   => StockOpname::count(),
        ];

        return view('pengaturan', compact('warehouse', 'stats'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'code'              => ['required', 'string', 'max:30'],
            'doc_code'          => ['required', 'string', 'max:20'],
            'name'              => ['required', 'string', 'max:120'],
            'manager_name'      => ['required', 'string', 'max:120'],
            'default_min_stock' => ['required', 'integer', 'min:0'],
            'address'           => ['nullable', 'string', 'max:500'],
        ]);

        $validated['doc_code'] = strtoupper(trim($validated['doc_code']));

        $warehouse = Warehouse::first();

        if ($warehouse) {
            $warehouse->update($validated);
        } else {
            Warehouse::create($validated);
        }

        return redirect()
            ->route('settings.index')
            ->with('success', 'Profil gudang & PIC berhasil diperbarui.');
    }

    public function backupJson()
    {
        $filename = 'backup-inventori-' . now()->format('Y-m-d-His') . '.json';

        $payload = [
            'exported_at'   => now()->toIso8601String(),
            'warehouse'     => Warehouse::first(),
            'categories'    => Category::orderBy('id')->get(),
            'items'         => Item::orderBy('code_id')->get(),
            'v_master_stock'=> DB::table('v_master_stock')->orderBy('code_id')->get(),
            'inbounds'      => Inbound::orderBy('id')->get(),
            'bastbs'        => Bastb::orderBy('id')->get(),
            'outbounds'     => Outbound::orderBy('id')->get(),
            'defects'       => Defect::orderBy('id')->get(),
            'stock_opnames' => StockOpname::orderBy('id')->get(),
        ];

        return response()->streamDownload(function () use ($payload) {
            echo json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        }, $filename, [
            'Content-Type' => 'application/json; charset=UTF-8',
        ]);
    }

    public function updatePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password'         => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'current_password.current_password' => 'Kata sandi saat ini tidak sesuai.',
            'password.min'                      => 'Kata sandi baru minimal 8 karakter.',
            'password.confirmed'                => 'Konfirmasi kata sandi baru tidak cocok.',
        ]);

        $request->user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()
            ->route('settings.index')
            ->with('success', 'Kata sandi akun berhasil diperbarui.');
    }
}