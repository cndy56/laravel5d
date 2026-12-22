<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class Product extends Model
{
    use SoftDeletes;

    // Produk dianggap mendekati expired kalau sisa waktunya 30 hari atau kurang
    public const BATAS_EXPIRED = 30;

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'expired_at' => 'date',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    public function stockMovements(): HasMany
    {
        return $this->hasMany(StockMovement::class);
    }

    public function transactionDetails(): HasMany
    {
        return $this->hasMany(TransactionDetail::class);
    }

    // Dipanggil dengan Product::stokMenipis()
    public function scopeStokMenipis(Builder $query): void
    {
        $query->whereColumn('stock', '<=', 'minimum_stock')->orderBy('stock');
    }

    // Dipanggil dengan Product::hampirExpired()
    public function scopeHampirExpired(Builder $query): void
    {
        $query->whereDate('expired_at', '<=', today()->addDays(self::BATAS_EXPIRED))->orderBy('expired_at');
    }

    // Stok masih ada dan belum expired
    public function scopeBisaDijual(Builder $query): void
    {
        $query->where('stock', '>', 0)
            ->where(fn ($q) => $q->whereNull('expired_at')->orWhereDate('expired_at', '>=', today()));
    }

    /**
     * Satu-satunya cara mengubah stok, supaya setiap perubahan selalu tercatat.
     *
     * masuk/keluar : $jumlah = banyaknya barang
     * penyesuaian  : $jumlah = stok sebenarnya hasil hitung fisik
     */
    public function ubahStok(string $type, int $jumlah, int $userId, ?string $note = null): StockMovement
    {
        $movement = DB::transaction(function () use ($type, $jumlah, $userId, $note) {
            // Baris produk dikunci supaya dua orang tidak mengubah stok bersamaan
            $product = self::lockForUpdate()->findOrFail($this->id);

            $sebelum = $product->stock;
            $sesudah = match ($type) {
                'masuk' => $sebelum + $jumlah,
                'keluar' => $sebelum - $jumlah,
                'penyesuaian' => $jumlah,
            };

            if ($sesudah < 0) {
                throw ValidationException::withMessages([
                    'quantity' => "Stok {$product->name} tidak cukup. Sisa stok: $sebelum.",
                ]);
            }

            if ($sesudah === $sebelum) {
                throw ValidationException::withMessages([
                    'quantity' => "Stok {$product->name} sudah $sebelum, tidak ada yang berubah.",
                ]);
            }

            $product->update(['stock' => $sesudah]);

            return $product->stockMovements()->create([
                'user_id' => $userId,
                'type' => $type,
                'quantity' => abs($sesudah - $sebelum),
                'stock_before' => $sebelum,
                'stock_after' => $sesudah,
                'note' => $note,
            ]);
        });

        $this->refresh();

        return $movement;
    }
}
