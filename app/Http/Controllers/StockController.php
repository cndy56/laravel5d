<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class StockController extends Controller
{
    // Riwayat semua perubahan stok
    public function index(Request $request)
    {
        $jenis = $request->query('jenis');
        $produk = $request->query('produk');

        $movements = StockMovement::with(['product', 'user'])
            ->when($jenis, fn ($query) => $query->where('type', $jenis))
            ->when($produk, fn ($query) => $query->where('product_id', $produk))
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('stok.index', [
            'movements' => $movements,
            'products' => Product::orderBy('name')->get(),
            'jenis' => $jenis,
            'produk' => $produk,
        ]);
    }

    public function create(Request $request)
    {
        return view('stok.form', [
            'products' => Product::orderBy('name')->get(),
            'jenis' => $request->query('jenis', 'masuk'),
            'produk' => $request->query('produk'),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'product_id' => ['required', Rule::exists('products', 'id')->withoutTrashed()],
            'type' => ['required', Rule::in(StockMovement::TYPES)],
            // Penyesuaian boleh 0 karena bisa saja barangnya memang habis
            'quantity' => ['required', 'integer', $request->input('type') === 'penyesuaian' ? 'min:0' : 'min:1', 'max:100000'],
            // Alasan wajib untuk penyesuaian supaya bisa dipertanggungjawabkan
            'note' => ['nullable', 'required_if:type,penyesuaian', 'string', 'max:255'],
        ]);

        $product = Product::findOrFail($data['product_id']);
        $product->ubahStok($data['type'], (int) $data['quantity'], Auth::id(), $data['note'] ?? null);

        return redirect()->route('stok.index')
            ->with('success', "Stok {$product->name} berhasil diubah menjadi {$product->stock}.");
    }

    public function peringatan()
    {
        return view('stok.peringatan', [
            'stokMenipis' => Product::stokMenipis()->get(),
            'hampirExpired' => Product::hampirExpired()->get(),
        ]);
    }
}
