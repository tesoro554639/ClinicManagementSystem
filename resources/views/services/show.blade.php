@extends('layouts.app')

@section('title', 'Service Details')

@section('content')
<h2>Service Details</h2>

<div class="card">
    <div class="card-body">
        <h5 class="card-title">{{ $service->name }}</h5>
        <hr>
        <p><strong>Consultation Fee:</strong> ${{ number_format($service->consultation_fee, 2) }}</p>
    </div>
</div>

<a href="{{ route('services.index') }}" class="btn btn-secondary mt-3">Back to List</a>
@endsection
