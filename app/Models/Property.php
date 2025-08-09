<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Property extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'price',
        'address',
        'city',
        'state',
        'zip_code',
        'bedrooms',
        'bathrooms',
        'square_feet',
        'property_type',
        'status',
        'listing_date'
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'square_feet' => 'integer',
        'bedrooms' => 'integer',
        'bathrooms' => 'integer',
        'listing_date' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];
}