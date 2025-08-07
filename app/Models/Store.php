<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use App\Models\User;
use App\Models\Voucher;

class Store extends Model
{
    use HasFactory;

    /**
     * Die Attribute, die massenweise zuweisbar sind.
     *
     * @var array<int, string>
     */
    protected $fillable = ['name', 'location', 'email', 'code'];

    /**
     * Ein Store kann mehrere Benutzer haben.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function users()
    {
        return $this->hasMany(User::class);
    }

    /**
     * Ein Store kann mehrere eingelöste Gutscheine haben.
     *
     * Verknüpfung erfolgt über die Spalte "redeemed_at_store_id" im Voucher-Modell.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function vouchers()
    {
        return $this->hasMany(Voucher::class, 'redeemed_at_store_id');
    }

    /**
     * Boot-Methode zum automatischen Setzen des QR-Codes beim Anlegen.
     */
    protected static function booted(): void
    {
        static::creating(function ($store) {
            if (empty($store->code)) {
                $store->code = Str::uuid(); // Alternativ: Str::random(12) für kürzere Codes
            }
        });
    }
}
