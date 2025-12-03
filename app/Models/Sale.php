<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Sale extends Model
{
    protected $guarded = ['id'];

    /**
     * Relasi: Sale belongs to a Franchisee
     */
    public function franchisee(): BelongsTo
    {
        return $this->belongsTo(Franchisee::class);
    }

    /**
     * Relasi: Sale has many SaleItems
     */
    public function items(): HasMany
    {
        return $this->hasMany(SaleItem::class);
    }
}