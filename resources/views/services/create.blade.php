@extends('layouts.app')

@section('title', 'Add Service')

@section('content')
<h2>Add Service</h2>

<form action="{{ route('services.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label class="form-label">Service Name</label>
        <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Consultation Fee</label>
        <input type="number" step="0.01" name="consultation_fee" class="form-control" value="{{ old('consultation_fee') }}" required>
    </div>
    <button type="submit" class="btn btn-primary">Save</button>
    <a href="{{ route('services.index') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection
