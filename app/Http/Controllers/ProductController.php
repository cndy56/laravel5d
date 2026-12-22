<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $cari = $request->query('cari');
        $kategori = $request->query('kategori');

        $products = Product::with('category')
            ->when($cari, fn ($query) => $query->where(fn ($q) => $q
                ->where('name', 'like', "%$cari%")
                ->orWhere('code', 'like', "%$cari%")
                ->orWhere('brand', 'like', "%$cari%")))
            ->when($kategori, fn ($query) => $query->where('category_id', $kategori))
            ->orderBy('name')
            ->paginate(8)
            ->withQueryString(); // kata kunci pencarian tidak hilang saat pindah halaman

        return view('produk.index', [
            'products' => $products,
            'categories' => Category::orderBy('name')->get(),
            'cari' => $cari,
            'kategori' => $kategori,
        ]);
    }

    public function show(Product $product)
    {
        return view('produk.show', [
            'product' => $product,
            'riwayat' => $product->stockMovements()->with('user')->latest('id')->take(5)->get(),
        ]);
    }

    public function create()
    {
        return $this->form(new Product(['minimum_stock' => 5]));
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('products', 'public');
        }

        // Produk dan catatan stok awal harus tersimpan bersamaan
        DB::transaction(function () use ($data) {
            $product = Product::create($data);

            if ($product->stock > 0) {
                $product->stockMovements()->create([
                    'user_id' => Auth::id(),
                    'type' => 'masuk',
                    'quantity' => $product->stock,
                    'stock_before' => 0,
                    'stock_after' => $product->stock,
                    'note' => 'Stok awal',
                ]);
            }
        });

        return redirect()->route('produk.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(Product $product)
    {
        return $this->form($product);
    }

    public function update(Request $request, Product $product)
    {
        $data = $this->validasi($request, $product);
        $fotoLama = $product->photo;

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('products', 'public');
        }

        $product->update($data);

        // Hapus foto lama kalau sudah diganti
        if ($fotoLama && $fotoLama !== $product->photo) {
            Storage::disk('public')->delete($fotoLama);
        }

        return redirect()->route('produk.index')->with('success', 'Produk berhasil diubah.');
    }

    public function destroy(Product $product)
    {
        $product->delete(); // soft delete, riwayat transaksi tetap aman

        return redirect()->route('produk.index')->with('success', 'Produk berhasil dihapus.');
    }

    private function form(Product $product)
    {
        return view('produk.form', [
            'product' => $product,
            'categories' => Category::orderBy('name')->get(),
            'suppliers' => Supplier::orderBy('name')->get(),
        ]);
    }

    private function validasi(Request $request, ?Product $product = null): array
    {
        $rules = [
            'code' => ['required', 'string', 'max:30', Rule::unique('products')->ignore($product)],
            'name' => ['required', 'string', 'max:150'],
            'brand' => ['required', 'string', 'max:100'],
            'category_id' => ['required', 'exists:categories,id'],
            'supplier_id' => ['required', 'exists:suppliers,id'],
            'purchase_price' => ['required', 'integer', 'min:0', 'max:1000000000'],
            'selling_price' => ['required', 'integer', 'min:0', 'max:1000000000'],
            'minimum_stock' => ['required', 'integer', 'min:0', 'max:100000'],
            'expired_at' => ['nullable', 'date'],
            'photo' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];

        // Stok hanya diisi saat produk baru. Perubahan berikutnya lewat manajemen stok,
        // supaya semua perubahan tercatat.
        if (! $product) {
            $rules['stock'] = ['required', 'integer', 'min:0', 'max:100000'];
        }

        $data = $request->validate($rules);
        unset($data['photo']); // foto disimpan terpisah

        return $data;
    }
}
