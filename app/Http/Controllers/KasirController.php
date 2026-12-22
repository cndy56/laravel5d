<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class KasirController extends Controller
{
    // Isi keranjang disimpan di session: [id produk => jumlah]
    public function index(Request $request)
    {
        $cari = $request->query('cari');
        $keranjang = session('keranjang', []);
        $isiKeranjang = Product::whereIn('id', array_keys($keranjang))->orderBy('name')->get();

        // Buang produk yang ternyata sudah dihapus Admin
        $keranjang = array_intersect_key($keranjang, $isiKeranjang->keyBy('id')->all());
        session()->put('keranjang', $keranjang);

        return view('kasir.index', [
            'cari' => $cari,
            'products' => Product::bisaDijual()
                ->when($cari, fn ($query) => $query->where(fn ($q) => $q
                    ->where('name', 'like', "%$cari%")
                    ->orWhere('code', 'like', "%$cari%")
                    ->orWhere('brand', 'like', "%$cari%")))
                ->orderBy('name')
                ->paginate(8)
                ->withQueryString(),
            'keranjang' => $keranjang,
            'isiKeranjang' => $isiKeranjang,
            'subtotal' => $isiKeranjang->sum(fn ($product) => $product->selling_price * $keranjang[$product->id]),
        ]);
    }

    public function tambah(Product $product)
    {
        $jumlah = session('keranjang', [])[$product->id] ?? 0;

        return $this->simpanJumlah($product, $jumlah + 1);
    }

    public function ubah(Request $request, Product $product)
    {
        $data = $request->validate(['quantity' => ['required', 'integer', 'min:1', 'max:100000']]);

        return $this->simpanJumlah($product, (int) $data['quantity']);
    }

    public function hapus(int $id)
    {
        $keranjang = session('keranjang', []);
        unset($keranjang[$id]);
        session()->put('keranjang', $keranjang);

        return back();
    }

    public function checkout(Request $request)
    {
        $data = $request->validate([
            'discount' => ['nullable', 'integer', 'min:0'],
            'paid' => ['required', 'integer', 'min:0', 'max:1000000000'],
        ]);
        $keranjang = session('keranjang', []);

        if (! $keranjang) {
            throw ValidationException::withMessages(['keranjang' => 'Keranjang masih kosong.']);
        }

        // Kalau satu langkah gagal, semuanya dibatalkan. Jadi tidak ada transaksi setengah jadi.
        $transaction = DB::transaction(function () use ($data, $keranjang) {
            // Produk dikunci sampai selesai supaya stoknya tidak dipakai kasir lain
            $products = Product::bisaDijual()
                ->whereIn('id', array_keys($keranjang))
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            if ($products->count() !== count($keranjang)) {
                throw ValidationException::withMessages([
                    'keranjang' => 'Ada produk di keranjang yang sudah tidak bisa dijual. Hapus dulu dari keranjang.',
                ]);
            }

            // Harga diambil dari database, bukan dari form, supaya tidak bisa dimanipulasi
            $subtotal = $products->sum(fn ($product) => $product->selling_price * $keranjang[$product->id]);
            $diskon = (int) ($data['discount'] ?? 0);
            $total = $subtotal - $diskon;
            $bayar = (int) $data['paid'];

            if ($total < 0) {
                throw ValidationException::withMessages(['discount' => 'Diskon tidak boleh melebihi subtotal.']);
            }

            if ($bayar < $total) {
                throw ValidationException::withMessages(['paid' => 'Uang yang dibayar kurang.']);
            }

            $transaction = Transaction::create([
                'code' => Transaction::kodeBaru(),
                'user_id' => Auth::id(),
                'subtotal' => $subtotal,
                'discount' => $diskon,
                'total' => $total,
                'paid' => $bayar,
                'change' => $bayar - $total,
            ]);

            foreach ($products as $product) {
                $jumlah = $keranjang[$product->id];

                $transaction->details()->create([
                    'product_id' => $product->id,
                    'quantity' => $jumlah,
                    'price' => $product->selling_price,
                    'subtotal' => $product->selling_price * $jumlah,
                ]);

                $product->ubahStok('keluar', $jumlah, Auth::id(), "Penjualan {$transaction->code}");
            }

            return $transaction;
        });

        session()->forget('keranjang');

        return redirect()->route('transaksi.show', $transaction);
    }

    private function simpanJumlah(Product $product, int $jumlah)
    {
        if (! Product::bisaDijual()->whereKey($product->id)->exists()) {
            throw ValidationException::withMessages(['keranjang' => "{$product->name} tidak bisa dijual."]);
        }

        if ($jumlah > $product->stock) {
            throw ValidationException::withMessages([
                'keranjang' => "Stok {$product->name} tidak cukup. Sisa stok: {$product->stock}.",
            ]);
        }

        $keranjang = session('keranjang', []);
        $keranjang[$product->id] = $jumlah;
        session()->put('keranjang', $keranjang);

        return back();
    }
}
