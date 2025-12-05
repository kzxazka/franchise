<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InventoryBranch extends Model
{
    protected $guarded = ['id'];
    
    // Konstanta untuk menentukan batas stok minimum
    const LOW_STOCK_THRESHOLD = 50; 

    public function franchisee(): BelongsTo
    {
        return $this->belongsTo(Franchisee::class);
    }
    
    /**
     * Helper: Mengecek apakah stok saat ini berada di bawah batas minimum.
     */
    public function isLow(): bool
    {
        return $this->stock <= self::LOW_STOCK_THRESHOLD;
    }
}