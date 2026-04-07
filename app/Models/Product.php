<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name',
        'price',
        'is_available',
        'description',
        'category' // Předpokládám, že toto je název sloupce s ID v DB
    ];

    // Definice vztahu ke kategorii
    public function categoryRel()
    {
        return $this->belongsTo(Category::class, 'category', 'id');
    }
}