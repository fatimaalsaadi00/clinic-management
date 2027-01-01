<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Translatable\HasTranslations;

class MedicalService extends Model
{
    use HasTranslations, SoftDeletes;

    protected $fillable = [
        'name',
        'description',
        'price',
        'is_active',
    ];

    public array $translatable = [
        'name',
        'description',
    ];

    protected $casts = [
        'price'     => 'decimal:2',
        'is_active' => 'boolean',
    ];

    //
}
