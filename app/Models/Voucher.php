<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use App\Models\Store;

class Voucher extends Model
{
    use HasFactory;

    /**
     * Die Attribute, die massenweise zuweisbar sind.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'code',
        'sold',
        'sold_at',
        'redeemed',
        'redeemed_at',
        'redeemed_at_store_id',
    ];

    /**
     * Die Attribute, die automatisch als Typ gecastet werden.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'sold' => 'boolean',
        'redeemed' => 'boolean',
        'sold_at' => 'datetime',
        'redeemed_at' => 'datetime',
    ];

    /**
     * Beim Erstellen automatisch einen UUID-Code setzen, falls keiner vorhanden ist.
     */
    protected static function booted(): void
    {
        static::creating(function ($voucher) {
            if (empty($voucher->code)) {
                $voucher->code = Str::uuid();
            }
        });
    }

    /**
     * Das Geschäft, in dem der Gutschein eingelöst wurde.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function store()
    {
        return $this->belongsTo(Store::class, 'redeemed_at_store_id');
    }
}
