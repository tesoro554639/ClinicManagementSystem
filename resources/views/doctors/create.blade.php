@extends('layouts.app')

@section('title', 'Add Doctor')

@section('content')
<h2>Add Doctor</h2>

<form action="{{ route('doctors.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label class="form-label">Full Name</label>
        <input type="text" name="full_name" class="form-control" value="{{ old('full_name') }}" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Specialization</label>
        <input type="text" name="specialization" class="form-control" value="{{ old('specialization') }}" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Qualifications</label>
        <textarea name="qualifications" class="form-control" rows="3" required>{{ old('qualifications') }}</textarea>
    </div>
    <div class="mb-3">
        <label class="form-label">Schedule Days</label>
        <input type="text" name="schedule_days" class="form-control" value="{{ old('schedule_days') }}" placeholder="e.g., Mon-Fri" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Start Time</label>
        <input type="time" name="schedule_time_start" class="form-control" value="{{ old('schedule_time_start') }}" required>
    </div>
    <div class="mb-3">
        <label class="form-label">End Time</label>
        <input type="time" name="schedule_time_end" class="form-control" value="{{ old('schedule_time_end') }}" required>
    </div>
    <button type="submit" class="btn btn-primary">Save</button>
    <a href="{{ route('doctors.index') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection
