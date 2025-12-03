<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $guarded = ['id'];

    /**
     * Relasi: Product has many SaleItems
     */
    public function saleItems(): HasMany
    {
        return $this->hasMany(SaleItem::class);
    }
}