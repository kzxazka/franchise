<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FranchiseApplication extends Model
{
    // Nama tabel secara default adalah 'franchise_applications'
    
    protected $guarded = ['id'];
    
    protected $fillable = [
        'name', 
        'email', 
        'phone', 
        'location_preference', 
        'status', // 'pending', 'reviewed', 'approved', 'rejected'
        'notes'
    ];
}