@extends('layouts.admin')

@section('content')
<div class="panel-card tilt-card">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0">Properties</h4>
        <a href="{{ route('admin.properties.create') }}" class="btn btn-success">+ Add Property</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="table-responsive">
        <table class="table table-dark table-hover align-middle">
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Title</th>
                    <th>Type</th>
                    <th>City</th>
                    <th>Price</th>
                    <th>Featured</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($properties as $property)
                    <tr>
                        <td>
                            <img src="{{ asset('storage/' . $property->featured_image) }}" alt="{{ $property->title }}" width="80" class="rounded">
                        </td>
                        <td>{{ $property->title }}</td>
                        <td>{{ $property->propertyType->name ?? '-' }}</td>
                        <td>{{ $property->city }}</td>
                        <td>₹{{ number_format($property->price) }}</td>
                        <td>
                            @if($property->is_featured)
                                <span class="badge bg-success">Yes</span>
                            @else
                                <span class="badge bg-secondary">No</span>
                            @endif
                        </td>
                        <td class="d-flex gap-2">
                            <a href="{{ route('admin.properties.edit', $property->id) }}" class="btn btn-sm btn-primary">Edit</a>
                            <form action="{{ route('properties.destroy', $property->id) }}"
                                method="POST">
                          
                              @csrf
                              @method('DELETE')
                          
                              <button type="submit"
                                  onclick="return confirm('Delete this property?')">
                                  Delete
                              </button>
                          </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center">No properties found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection