<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class ProductVariant extends Model
{
    use HasTranslations;

    public $translatable = ['name', 'description'];

    protected $fillable = [
        'product_id',
        'sku',
        'name',
        'description',
        'image',
        'price',
        'stock',
        'is_active',
    ];
}
