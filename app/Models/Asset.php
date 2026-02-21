<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Asset extends Model
{
    protected $fillable = [
        'asset_code', 
        'name', 
        'category_id', 
        'location_id', 
        'status',
        'created_by'
    ];

    // JEMBATAN KE KATEGORI
    public function category(): BelongsTo
    {
        return $this->belongsTo(AssetCategory::class, 'category_id');
    }

    // JEMBATAN KE LOKASI
    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'location_id');
    }
}