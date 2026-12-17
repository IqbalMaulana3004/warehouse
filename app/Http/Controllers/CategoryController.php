<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    public function index()
    {
        $stockByCategory = DB::table('items')
            ->join('v_master_stock', 'v_master_stock.id', '=', 'items.id')
            ->select('items.category_id', DB::raw('COALESCE(SUM(v_master_stock.total), 0) as total_stock'))
            ->groupBy('items.category_id')
            ->pluck('total_stock', 'items.category_id');

        $categories = Category::withCount('items')
            ->orderBy('name')
            ->get()
            ->map(function ($cat) use ($stockByCategory) {
                $cat->total_stock = (int) ($stockByCategory[$cat->id] ?? 0);
                return $cat;
            });

        return view('inventori.kategori', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->merge([
            'code' => strtoupper(trim((string) $request->code)),
        ]);

        // $validated = $request->validate([
        //     'code'        => ['required', 'string', 'max:20', 'unique:categories,code'],
        //     'name'        => ['required', 'string', 'max:100'],
        //     'description' => ['nullable', 'string', 'max:1000'],
        // ]);

        // Di store():
        $validated = $request->validate([
            'code'        => ['required', 'string', 'max:20', Rule::unique('categories', 'code')],
            'name'        => ['required', 'string', 'max:100', Rule::unique('categories', 'name')],
            'description' => ['nullable', 'string', 'max:255'],
        ], [
            'code.unique' => 'Kode kategori sudah terdaftar.',
            'name.unique' => 'Nama kategori sudah ada di dalam tabel.',
        ]);

        Category::create($validated);

        return redirect()
            ->route('categories.index')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function update(Request $request, Category $category)
    {
        $request->merge([
            'code' => strtoupper(trim((string) $request->code)),
        ]);

        // $validated = $request->validate([
        //     'code'        => ['required', 'string', 'max:20', Rule::unique('categories', 'code')->ignore($category->id)],
        //     'name'        => ['required', 'string', 'max:100'],
        //     'description' => ['nullable', 'string', 'max:1000'],
        // ]);

        // Di update(Request $request, Category $category):
        $validated = $request->validate([
            'code'        => ['required', 'string', 'max:20', Rule::unique('categories', 'code')->ignore($category->id)],
            'name'        => ['required', 'string', 'max:100', Rule::unique('categories', 'name')->ignore($category->id)],
            'description' => ['nullable', 'string', 'max:255'],
        ], [
            'code.unique' => 'Kode kategori sudah dipakai kategori lain.',
            'name.unique' => 'Nama kategori sudah dipakai kategori lain.',
        ]);
        
        $category->update($validated);

        return redirect()
            ->route('categories.index')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(Category $category)
    {
        if ($category->items()->exists()) {
            return redirect()
                ->route('categories.index')
                ->with('error', 'Kategori tidak dapat dihapus karena masih digunakan oleh barang.');
        }

        $category->delete();

        return redirect()
            ->route('categories.index')
            ->with('success', 'Kategori berhasil dihapus.');
    }
}