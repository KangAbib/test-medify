<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class KategoriItem extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'kode',
        'nama',
    ];

    // 🔗 Relasi ke MasterItem (many to many)
    public function items()
    {
        return $this->belongsToMany(MasterItem::class, 'item_kategori');
    }
}
