<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CoinTransaction extends Model
{
    use HasFactory;

    protected $table = 'coin_transactions';

    /* ==========================================
       01. ATRIBUT TRANSAKSI
    ========================================== */

    protected $fillable = [
        'order_id',
        'player_id',
        'package_id',
        'coins',
        'bonus_coins',
        'amount',
        'status',
        'is_sandbox',
        'coins_added',
        'snap_token',
        'redirect_url',
        'payment_type',
        'transaction_id',
        'paid_at',
        'credited_at',
        'balance_before',
        'balance_after',
    ];

    /* ==========================================
       02. TIPE DATA
    ========================================== */

    protected $casts = [
        'player_id' => 'integer',
        'package_id' => 'integer',
        'coins' => 'integer',
        'bonus_coins' => 'integer',
        'amount' => 'integer',
        'balance_before' => 'integer',
        'balance_after' => 'integer',
        'is_sandbox' => 'boolean',
        'coins_added' => 'boolean',
        'paid_at' => 'datetime',
        'credited_at' => 'datetime',
    ];

    /* ==========================================
       03. RELASI AKUN PEMAIN
    ========================================== */

    public function player()
    {
        return $this->belongsTo(
            FoodDropPlayer::class,
            'player_id'
        );
    }

    /* ==========================================
       04. RELASI PAKET KOIN
    ========================================== */

    public function package()
    {
        return $this->belongsTo(
            CoinPackage::class,
            'package_id'
        );
    }

    /* ==========================================
       05. TOTAL KOIN PEMBELIAN
    ========================================== */

    public function getTotalCoinsAttribute()
    {
        return (int) $this->coins
            + (int) $this->bonus_coins;
    }

    /* ==========================================
       06. STATUS PEMBAYARAN
    ========================================== */

    public function isPaid(): bool
    {
        return $this->status === 'paid'
            && $this->coins_added;
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isFailed(): bool
    {
        return in_array(
            $this->status,
            [
                'failed',
                'failure',
                'deny',
                'cancel',
                'expire',
                'checkout_error',
            ],
            true
        );
    }
}