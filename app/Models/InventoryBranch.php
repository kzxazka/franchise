<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InventoryBranch extends Model
{
    protected $guarded = ['id'];

    /**
     * Relasi: InventoryBranch belongs to a Franchisee
     */
    public function franchisee(): BelongsTo
    {
        return $this->belongsTo(Franchisee::class);
    }
}