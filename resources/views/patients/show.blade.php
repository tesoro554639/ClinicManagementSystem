@extends('layouts.app')

@section('title', 'Patient Details')

@section('content')
<h2>Patient Details</h2>

<div class="card">
    <div class="card-body">
        <h5 class="card-title">{{ $patient->full_name }}</h5>
        <hr>
        <p><strong>Date of Birth:</strong> {{ $patient->date_of_birth }}</p>
        <p><strong>Gender:</strong> {{ ucfirst($patient->gender) }}</p>
        <p><strong>Contact:</strong> {{ $patient->contact }}</p>
        <p><strong>Address:</strong> {{ $patient->address }}</p>
        <p><strong>Medical History:</strong> {{ $patient->medical_history ?? 'N/A' }}</p>
        <p><strong>Emergency Contact:</strong> {{ $patient->emergency_contact }}</p>
    </div>
</div>

<a href="{{ route('patients.index') }}" class="btn btn-secondary mt-3">Back to List</a>
@endsection
