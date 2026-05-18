@extends('layouts.admin')

@section('content')
<div class="panel-card tilt-card">
    <h4 class="mb-4">Edit Property</h4>

    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form action="{{ route('admin.properties.update', $property) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Title</label>
                <input type="text" name="title" class="form-control" value="{{ old('title', $property->title) }}">
            </div>

            <div class="col-md-6">
                <label class="form-label">Property Type</label>
                <select name="property_type_id" class="form-select">
                    <option value="">Select Type</option>
                    @foreach($propertyTypes as $type)
                        <option value="{{ $type->id }}" @selected(old('property_type_id', $property->property_type_id) == $type->id)>{{ $type->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-6">
                <label class="form-label">City</label>
                <input type="text" name="city" class="form-control" value="{{ old('city', $property->city) }}">
            </div>

            <div class="col-md-6">
                <label class="form-label">Price</label>
                <input type="number" name="price" class="form-control" value="{{ old('price', $property->price) }}">
            </div>

            <div class="col-md-4">
                <label class="form-label">Sq.ft</label>
                <input type="number" name="sq_ft" class="form-control" value="{{ old('sq_ft', $property->sq_ft) }}">
            </div>

            <div class="col-md-4">
                <label class="form-label">Rooms</label>
                <input type="number" name="rooms" class="form-control" value="{{ old('rooms', $property->rooms) }}">
            </div>

            <div class="col-md-4">
                <label class="form-label">Bathrooms</label>
                <input type="number" name="bathrooms" class="form-control" value="{{ old('bathrooms', $property->bathrooms) }}">
            </div>

            <div class="col-12">
                <label class="form-label">Description</label>
                <textarea name="description" rows="5" class="form-control">{{ old('description', $property->description) }}</textarea>
            </div>

            <div class="col-md-8">
                <label class="form-label">Featured Image</label>
                <input type="file" name="featured_image" class="form-control">
                <small class="text-muted">Current: {{ $property->featured_image }}</small>
            </div>

            <div class="col-md-4 d-flex align-items-center">
                <div class="form-check mt-4">
                    <input type="checkbox" name="is_featured" class="form-check-input" id="is_featured" value="1" @checked($property->is_featured)>
                    <label class="form-check-label" for="is_featured">Featured Property</label>
                </div>
            </div>

            <div class="col-12">
                <button type="submit" class="btn btn-primary">Update Property</button>
                <a href="{{ route('admin.properties.index') }}" class="btn btn-outline-light">Cancel</a>
            </div>
        </div>
    </form>
</div>
@endsection