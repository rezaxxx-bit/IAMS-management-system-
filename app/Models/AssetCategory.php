<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AssetCategory extends Model
{
    use HasFactory;

    // Ini memberi tahu Laravel kolom mana saja yang boleh diisi
    protected $fillable = ['name', 'code', 'description', 'depreciation_rate', 'useful_life'];

    // Menghubungkan kategori ke banyak aset
    public function assets()
    {
        return $this->hasMany(Asset::class, 'category_id');
    }
}