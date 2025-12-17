<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Testing\Fluent\Concerns\Has;
use Spatie\Translatable\HasTranslations;

class VariantOption extends Model
{
    use HasTranslations;

    public $translatable = ['name'];

    protected $fillable = [
        'variant_id',
        'name',
    ];
}
