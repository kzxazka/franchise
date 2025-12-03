<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Franchisee extends Model
{
    protected $guarded = ['id'];

    /**
     * Relasi: Franchisee has many Users (Staf/Pemilik Cabang)
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    /**
     * Relasi: Franchisee has many Sales (Penjualan)
     */
    public function sales(): HasMany
    {
        return $this->hasMany(Sale::class);
    }

    /**
     * Relasi: Franchisee has many InventoryBranches (Stok Cabang)
     */
    public function inventories(): HasMany
    {
        return $this->hasMany(InventoryBranch::class);
    }

    /**
     * Relasi: Franchisee has many Orders (Permintaan Stok)
     */
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }
}