@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row g-4">
        <div class="col-lg-7">
            <div class="detail-image-wrap">
                <img src="{{ asset('storage/' . $property->featured_image) }}" class="detail-image" alt="{{ $property->title }}">
            </div>
        </div>

        <div class="col-lg-5">
            <div class="panel-card text-white">
                <span class="badge bg-info text-dark mb-3">{{ $property->propertyType->name ?? '-' }}</span>
                <h2 class="fw-bold">{{ $property->title }}</h2>
                <p class="text-light mb-2"><strong>Location:</strong> {{ $property->city }}</p>
                <p class="text-light mb-2"><strong>Sq.ft:</strong> {{ $property->sq_ft ?? '-' }}</p>
                <p class="text-light mb-2"><strong>Rooms:</strong> {{ $property->rooms ?? '-' }}</p>
                <p class="text-light mb-2"><strong>Bathrooms:</strong> {{ $property->bathrooms ?? '-' }}</p>
                <h3 class="text-info fw-bold mb-3">₹{{ number_format($property->price) }}</h3>
                <p class="text-light">{{ $property->description }}</p>
            </div>
        </div>
    </div>

    <div class="mt-5">
        <h3 class="text-white mb-4">Related Properties</h3>
        <div class="row g-4">
            @foreach($relatedProperties as $item)
            <div class="col-md-3">
                <a href="{{ route('property.show', $item) }}" class="property-link">
                    <div class="property-card hover-property h-100">
                        <div class="card-image-wrap">
                            <img src="{{ asset('storage/' . $item->featured_image) }}" class="card-image" alt="{{ $item->title }}">
                            <div class="property-hover">
                                <h5 class="text-white">{{ $item->title }}</h5>
                                <p class="mb-0 text-light">{{ $item->city }}</p>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            @endforeach
        </div>
    </div>
</div>

<div class="mt-5 panel-card text-white">
  <h4 class="mb-4">Send Enquiry</h4>

  @if(session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  <form method="POST" action="{{ route('enquiries.store', $property) }}">
      @csrf
      <div class="row g-3">
          <div class="col-md-6">
              <input type="text" name="name" class="form-control" placeholder="Your Name" required>
          </div>
          <div class="col-md-6">
              <input type="text" name="mobile" class="form-control" placeholder="Mobile Number" required>
          </div>
          <div class="col-md-6">
              <input type="email" name="email" class="form-control" placeholder="Email Address" required>
          </div>
          <div class="col-12">
              <textarea name="message" class="form-control" rows="4" placeholder="Message" required></textarea>
          </div>
          <div class="col-12">
              <button type="submit" class="btn btn-primary">Submit Enquiry</button>
          </div>
      </div>
  </form>
</div>
@endsection