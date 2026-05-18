@extends('layouts.app')

@section('content')
<section class="detail-section py-5">
    <div class="container">
        <div class="row g-4 align-items-center">
            <div class="col-lg-6">
                <div class="detail-image-wrap tilt-card">
                    <img src="{{ asset($property->featured_image) }}" alt="{{ $property->title }}" class="detail-image">
                </div>
            </div>
            <div class="col-lg-6">
                <div class="detail-box">
                    <span class="badge bg-info text-dark mb-3">{{ $property->property_type }}</span>
                    <h1 class="fw-bold mb-3">{{ $property->title }}</h1>
                    <h3 class="text-primary mb-3">₹{{ number_format($property->price) }}</h3>
                    <p class="text-light mb-2"><strong>Property Type:</strong> {{ $property->property_type }}</p>
                    <p class="text-light mb-2"><strong>City:</strong> {{ $property->city }}</p>
                    <p class="mb-4">{{ $property->description }}</p>

                    <button class="btn btn-success btn-lg"
                            data-bs-toggle="modal"
                            data-bs-target="#enquiryModal">
                        Enquiry Now
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="modal fade" id="enquiryModal" tabindex="-1" aria-labelledby="enquiryModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content enquiry-modal">
            <div class="modal-header">
                <h5 class="modal-title" id="enquiryModalLabel">Send Enquiry</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="formAlert"></div>

                <form id="enquiryForm">
                    @csrf
                    <input type="hidden" name="property_id" value="{{ $property->id }}">

                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input type="text" class="form-control" name="name">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Mobile Number</label>
                        <input type="text" class="form-control" name="mobile">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" name="email">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Message</label>
                        <textarea class="form-control" name="message" rows="4"></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Submit Enquiry</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection