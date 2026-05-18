@extends('layouts.admin')

@section('content')
<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="stat-card tilt-card">
            <div class="stat-icon bg-primary"><i class="bi bi-house"></i></div>
            <h3>24</h3>
            <p>Properties</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card tilt-card">
            <div class="stat-icon bg-success"><i class="bi bi-chat-left-text"></i></div>
            <h3>18</h3>
            <p>Enquiries</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card tilt-card">
            <div class="stat-icon bg-warning"><i class="bi bi-stars"></i></div>
            <h3>1</h3>
            <p>AI Feature</p>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="panel-card tilt-card">
            <h5 class="mb-3">Welcome</h5>
            <p class="text-muted mb-0">
                Manage properties, enquiries, and AI-generated content from this dashboard. This layout is designed for a premium 3D admin experience.
            </p>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="panel-card tilt-card">
            <h5 class="mb-3">Quick Actions</h5>
            <a href="{{ route('admin.properties.index') }}" class="btn btn-primary w-100 mb-2">Add / Manage Properties</a>
            <a href="{{ route('admin.enquiries.index') }}" class="btn btn-outline-light w-100">View Enquiries</a>
        </div>
    </div>
</div>
@endsection