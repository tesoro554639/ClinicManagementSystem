@extends('layouts.app')

@section('title', 'Edit Service')

@section('content')
<h2>Edit Service</h2>

<form action="{{ route('services.update', $service) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label class="form-label">Service Name</label>
        <input type="text" name="name" class="form-control" value="{{ $service->name }}" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Consultation Fee</label>
        <input type="number" step="0.01" name="consultation_fee" class="form-control" value="{{ $service->consultation_fee }}" required>
    </div>
    <button type="submit" class="btn btn-primary">Update</button>
    <a href="{{ route('services.index') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection
