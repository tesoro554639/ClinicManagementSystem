@extends('layouts.app')

@section('title', 'Edit Patient')

@section('content')
<h2>Edit Patient</h2>

<form action="{{ route('patients.update', $patient) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label class="form-label">Full Name</label>
        <input type="text" name="full_name" class="form-control" value="{{ $patient->full_name }}" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Date of Birth</label>
        <input type="date" name="date_of_birth" class="form-control" value="{{ $patient->date_of_birth }}" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Gender</label>
        <select name="gender" class="form-control" required>
            <option value="male" {{ $patient->gender == 'male' ? 'selected' : '' }}>Male</option>
            <option value="female" {{ $patient->gender == 'female' ? 'selected' : '' }}>Female</option>
            <option value="other" {{ $patient->gender == 'other' ? 'selected' : '' }}>Other</option>
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label">Contact</label>
        <input type="text" name="contact" class="form-control" value="{{ $patient->contact }}" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Address</label>
        <textarea name="address" class="form-control" rows="3" required>{{ $patient->address }}</textarea>
    </div>
    <div class="mb-3">
        <label class="form-label">Medical History</label>
        <textarea name="medical_history" class="form-control" rows="3">{{ $patient->medical_history }}</textarea>
    </div>
    <div class="mb-3">
        <label class="form-label">Emergency Contact</label>
        <input type="text" name="emergency_contact" class="form-control" value="{{ $patient->emergency_contact }}" required>
    </div>
    <button type="submit" class="btn btn-primary">Update</button>
    <a href="{{ route('patients.index') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection
