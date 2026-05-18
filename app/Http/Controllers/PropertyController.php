<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Property;

class PropertyController extends Controller
{
    public function index()
    {
        $properties = Property::latest('created_at')->get();
        return view('home', compact('properties'));
    }

    public function show(Property $property)
    {
        return view('property', compact('property'));
    }
}