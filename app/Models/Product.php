<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_code',
        'name',
        'quantity',
        'photo',
        'price',
        'entry_date',
        'expiration_date',
    ];

    protected $casts = [
        'entry_date'      => 'date',
        'expiration_date' => 'date',
        'price'           => 'decimal:2',
    ];
}
