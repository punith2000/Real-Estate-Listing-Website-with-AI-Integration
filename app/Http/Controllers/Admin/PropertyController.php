<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Property;
use App\Models\PropertyType;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class PropertyController extends Controller
{
    public function index()
    {
        $properties = Property::with('propertyType')->latest()->get();
        return view('admin.properties.index', compact('properties'));
    }

    public function create()
    {
        $propertyTypes = PropertyType::all();
        return view('admin.properties.create', compact('propertyTypes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'property_type_id' => 'nullable|integer',
            'title' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'sq_ft' => 'nullable|integer|min:1',
            'rooms' => 'nullable|integer|min:0',
            'bathrooms' => 'nullable|integer|min:0',
            'description' => 'required|string',
            'featured_image' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            'is_featured' => 'nullable|boolean',
        ]);

        $imagePath = $request->file('featured_image')->store('properties', 'public');

        Property::create([
            'property_type_id' => $validated['property_type_id'],
            'title' => $validated['title'],
            'slug' => Str::slug($validated['title']) . '-' . Str::random(5),
            'city' => $validated['city'],
            'price' => $validated['price'],
            'sq_ft' => $validated['sq_ft'] ?? null,
            'rooms' => $validated['rooms'] ?? null,
            'bathrooms' => $validated['bathrooms'] ?? null,
            'description' => $validated['description'],
            'featured_image' => $imagePath,
            'is_featured' => $request->boolean('is_featured'),
        ]);

        return redirect()->route('admin.properties.index')->with('success', 'Property created successfully.');
    }

    public function edit(Property $property)
    {
        $propertyTypes = PropertyType::all();
        return view('admin.properties.edit', compact('property', 'propertyTypes'));
    }

    public function update(Request $request, Property $property)
{
    $request->validate([
        'title' => 'required',
        'city' => 'required',
        'price' => 'required|numeric',
        'description' => 'required',
        'property_type_id' => 'required',
    ]);

    $data = [
        'property_type_id' => $request->property_type_id,
        'slug' => Str::slug($request->title),
        'slug' => Str::slug($request->title),
        'city' => $request->city,
        'price' => $request->price,
        'sq_ft' => $request->sq_ft,
        'rooms' => $request->rooms,
        'bathrooms' => $request->bathrooms,
        'description' => $request->description,
        'is_featured' => $request->has('is_featured'),
    ];

    if ($request->hasFile('featured_image')) {

        if ($property->featured_image && file_exists(public_path('storage/' . $property->featured_image))) {
            unlink(public_path('storage/' . $property->featured_image));
        }

        $image = $request->file('featured_image');
        $path = $image->store('properties', 'public');

        $data['featured_image'] = $path;
    }

    $property->update($data);

    return redirect()
        ->route('admin.properties.index')
        ->with('success', 'Property updated successfully');
}

public function destroy($id)
{
    $property = Property::findOrFail($id);

    if (!$property) {
        return redirect()
            ->back()
            ->with('error', 'Property not found');
    }

    try {

        if ($property->featured_image &&
            file_exists(public_path('storage/' . $property->featured_image))) {

            unlink(public_path('storage/' . $property->featured_image));
        }

        $property->delete();

        return redirect()
            ->route('admin.properties.index')
            ->with('success', 'Property deleted successfully');

    } catch (\Exception $e) {

        return redirect()
            ->back()
            ->with('error', $e->getMessage());
    }
}
}