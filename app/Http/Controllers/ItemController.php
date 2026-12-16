<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use App\Models\Warehouse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ItemController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->q);
        $categoryId = $request->category_id;
        $status = $request->status;

        $items = DB::table('items as i')
            ->join('categories as c', 'c.id', '=', 'i.category_id')
            ->join('v_master_stock as v', 'v.id', '=', 'i.id')
            ->select(
                'i.id',
                'i.category_id',
                'i.warehouse_id',
                'i.code_id',
                'i.description',
                'i.unit',
                'i.opening_stock',
                'i.transfer_qty',
                'i.min_stock',
                'c.name as category_name',
                'v.inbound as inbound_qty',
                'v.outbound as outbound_qty',
                'v.defect as defect_qty',
                'v.total as total_stock'
            )
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('i.code_id', 'like', "%{$q}%")
                        ->orWhere('i.description', 'like', "%{$q}%");
                });
            })
            ->when($categoryId, function ($query) use ($categoryId) {
                $query->where('i.category_id', $categoryId);
            })
            ->when($status === 'tersedia', function ($query) {
                $query->whereRaw('v.total > i.min_stock');
            })
            ->when($status === 'menipis', function ($query) {
                $query->whereRaw('v.total > 0 AND v.total <= i.min_stock');
            })
            ->when($status === 'kosong', function ($query) {
                $query->whereRaw('v.total <= 0');
            })
            ->orderBy('i.code_id')
            ->get();

        $categories = Category::orderBy('name')->get();

        return view('inventori.barang', compact('items', 'categories'));
    }

    public function store(Request $request)
    {
        $request->merge([
            'code_id' => trim((string) $request->code_id),
        ]);

        $validated = $request->validate([
            'code_id'       => ['required', 'string', 'max:20', 'unique:items,code_id'],
            'description'   => ['required', 'string', 'max:150'],
            'category_id'   => ['required', 'exists:categories,id'],
            'unit'          => ['required', 'string', 'max:30'],
            'opening_stock' => ['nullable', 'integer', 'min:0'],
            'transfer_qty'  => ['nullable', 'integer', 'min:0'],
            'min_stock'     => ['nullable', 'integer', 'min:0'],
        ]);

        $warehouse = Warehouse::firstOrCreate(
            ['code' => 'WH 009'],
            [
                'doc_code'          => 'WHBJM',
                'name'              => 'Kota Banjarmasin',
                'manager_name'      => 'Iqbal Maulana',
                'default_min_stock' => 5,
            ]
        );

        Item::create([
            'category_id'   => $validated['category_id'],
            'warehouse_id'  => $warehouse->id,
            'code_id'       => $validated['code_id'],
            'description'   => $validated['description'],
            'unit'          => $validated['unit'],
            'opening_stock' => $validated['opening_stock'] ?? 0,
            'transfer_qty'  => $validated['transfer_qty'] ?? 0,
            'min_stock'     => $validated['min_stock'] ?? $warehouse->default_min_stock,
        ]);

        return redirect()
            ->route('items.index')
            ->with('success', 'Barang berhasil ditambahkan.');
    }

    public function update(Request $request, Item $item)
    {
        $request->merge([
            'code_id' => trim((string) $request->code_id),
        ]);

        $validated = $request->validate([
            'code_id'       => ['required', 'string', 'max:20', Rule::unique('items', 'code_id')->ignore($item->id)],
            'description'   => ['required', 'string', 'max:150'],
            'category_id'   => ['required', 'exists:categories,id'],
            'unit'          => ['required', 'string', 'max:30'],
            'opening_stock' => ['nullable', 'integer', 'min:0'],
            'transfer_qty'  => ['nullable', 'integer', 'min:0'],
            'min_stock'     => ['nullable', 'integer', 'min:0'],
        ]);

        $item->update([
            'category_id'   => $validated['category_id'],
            'code_id'       => $validated['code_id'],
            'description'   => $validated['description'],
            'unit'          => $validated['unit'],
            'opening_stock' => $validated['opening_stock'] ?? 0,
            'transfer_qty'  => $validated['transfer_qty'] ?? 0,
            'min_stock'     => $validated['min_stock'] ?? 5,
        ]);

        return redirect()
            ->route('items.index')
            ->with('success', 'Data barang berhasil diperbarui.');
    }

    public function destroy(Item $item)
    {
        $hasTransactions = DB::table('inbounds')->where('item_id', $item->id)->exists()
            || DB::table('outbounds')->where('item_id', $item->id)->exists()
            || DB::table('defects')->where('item_id', $item->id)->exists()
            || DB::table('stock_opnames')->where('item_id', $item->id)->exists();

        if ($hasTransactions) {
            return redirect()
                ->route('items.index')
                ->with('error', 'Barang tidak dapat dihapus karena sudah memiliki riwayat transaksi atau opname.');
        }

        $item->delete();

        return redirect()
            ->route('items.index')
            ->with('success', 'Barang berhasil dihapus.');
    }
}