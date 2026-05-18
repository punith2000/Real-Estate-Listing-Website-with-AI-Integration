<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enquiry;

class EnquiryController extends Controller
{
    public function index()
    {
        $enquiries = Enquiry::with('property')->latest()->get();
        return view('admin.enquiries.index', compact('enquiries'));
    }
}