<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Transaction extends Model
{
    protected $guarded = ['id'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function details(): HasMany
    {
        return $this->hasMany(TransactionDetail::class);
    }

    // Kode unik per hari, contoh: TRX-20261223-0001. Dipanggil di dalam DB::transaction.
    public static function kodeBaru(): string
    {
        $awalan = 'TRX-'.today()->format('Ymd').'-';
        $terakhir = self::where('code', 'like', "$awalan%")->lockForUpdate()->max('code');
        $nomor = $terakhir ? (int) substr($terakhir, strlen($awalan)) + 1 : 1;

        return $awalan.str_pad($nomor, 4, '0', STR_PAD_LEFT);
    }
}
