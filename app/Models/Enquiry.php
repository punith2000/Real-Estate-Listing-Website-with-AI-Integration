<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Enquiry extends Model
{
    use HasFactory;

    protected $fillable = [
        'property_id',
        'name',
        'mobile',
        'email',
        'message',
    ];

    public function property()
    {
        return $this->belongsTo(Property::class);
    }
}