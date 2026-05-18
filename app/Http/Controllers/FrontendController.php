<?php

namespace App\Http\Controllers;

use App\Models\Property;
use Illuminate\Http\Request;

class FrontendController extends Controller
{
    public function home()
    {
        $properties = Property::with('propertyType')
            ->latest()
            ->take(8)
            ->get();

        return view('home', compact('properties'));
    }

    public function show(Property $property)
    {
        $property->load('propertyType', 'enquiries');

        $relatedProperties = Property::with('propertyType')
            ->where('id', '!=', $property->id)
            ->latest()
            ->take(4)
            ->get();

        return view('property-details', compact('property', 'relatedProperties'));
    }
}