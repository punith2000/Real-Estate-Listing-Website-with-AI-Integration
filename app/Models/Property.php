<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\PropertyType;

class Property extends Model
{
    use HasFactory;

    protected $fillable = [
        'property_type_id',
        'title',
        'slug',
        'city',
        'price',
        'sq_ft',
        'rooms',
        'bathrooms',
        'featured_image',
        'description',
        'is_featured',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'is_featured' => 'boolean',
    ];

    public function propertyType()
    {
        return $this->belongsTo(PropertyType::class);
    }

    public function enquiries()
    {
        return $this->hasMany(\App\Models\Enquiry::class);
    }
}