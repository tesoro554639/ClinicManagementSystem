@extends('layouts.app')

@section('title', 'Doctor Details')

@section('content')
<h2>Doctor Details</h2>

<div class="card">
    <div class="card-body">
        <h5 class="card-title">{{ $doctor->full_name }}</h5>
        <hr>
        <p><strong>Specialization:</strong> {{ $doctor->specialization }}</p>
        <p><strong>Qualifications:</strong> {{ $doctor->qualifications }}</p>
        <p><strong>Schedule Days:</strong> {{ $doctor->schedule_days }}</p>
        <p><strong>Start Time:</strong> {{ $doctor->schedule_time_start }}</p>
        <p><strong>End Time:</strong> {{ $doctor->schedule_time_end }}</p>
    </div>
</div>

<a href="{{ route('doctors.index') }}" class="btn btn-secondary mt-3">Back to List</a>
@endsection
