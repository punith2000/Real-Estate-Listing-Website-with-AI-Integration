<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Models\Enquiry;
use Illuminate\Http\Request;

class EnquiryController extends Controller
{
    public function store(Request $request, Property $property)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'mobile' => 'required|string|max:20',
            'email' => 'required|email|max:255',
            'message' => 'required|string|max:1000',
        ]);

        $property->enquiries()->create($validated);

        return back()->with('success', 'Your enquiry has been submitted successfully.');
    }
}