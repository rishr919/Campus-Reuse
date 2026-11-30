<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Transaction extends Model
{
    protected $fillable = [
        'product_id',
        'product_name',
        'buyer_id',
        'seller_id',
        'status',
        'handover_at',
        'total_amount',
    ];

    protected function casts(): array
    {
        return [
            'handover_at' => 'datetime',
            'total_amount' => 'decimal:2',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function buyer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'buyer_id');
    }

    public function seller(): BelongsTo
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'diminta' => 'Menunggu konfirmasi',
            'diterima' => 'Siap reservasi',
            'ditolak' => 'Ditolak',
            'dipesan', 'direservasi' => 'Direservasi',
            'menunggu_serah_terima' => 'Menunggu serah terima',
            'selesai' => 'Selesai',
            'dibatalkan' => 'Dibatalkan',
            default => ucfirst(str_replace('_', ' ', $this->status)),
        };
    }
}
