@extends('layouts.admin')

@section('content')
<div class="panel-card tilt-card">
    <h4 class="mb-4">AI Property Description Generator</h4>

    <div id="aiAlert"></div>

    <form id="aiForm">
        @csrf
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label">Title</label>
                <input type="text" name="title" class="form-control">
            </div>
            <div class="col-md-4">
                <label class="form-label">Type</label>
                <input type="text" name="type" class="form-control">
            </div>
            <div class="col-md-4">
                <label class="form-label">City</label>
                <input type="text" name="city" class="form-control">
            </div>
            <div class="col-12">
                <button class="btn btn-primary" type="submit">Generate Description</button>
            </div>
            <div class="col-12">
                <label class="form-label mt-3">AI Description</label>
                <textarea name="description" id="aiDescription" rows="6" class="form-control"></textarea>
            </div>
        </div>
    </form>
</div>
@endsection