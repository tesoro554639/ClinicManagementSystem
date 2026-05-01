@extends('layouts.app')

@section('title', 'Book Appointment')

@section('content')
<h2>Book Appointment</h2>

<form action="{{ route('appointments.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label class="form-label">Patient</label>
        <select name="patient_id" class="form-control" required>
            <option value="">Select Patient</option>
            @foreach($patients as $patient)
                <option value="{{ $patient->id }}" {{ old('patient_id') == $patient->id ? 'selected' : '' }}>{{ $patient->full_name }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label">Doctor</label>
        <select name="doctor_id" class="form-control" required>
            <option value="">Select Doctor</option>
            @foreach($doctors as $doctor)
                <option value="{{ $doctor->id }}" {{ old('doctor_id') == $doctor->id ? 'selected' : '' }}>{{ $doctor->full_name }} ({{ $doctor->specialization }})</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label">Service</label>
        <select name="service_id" class="form-control" required>
            <option value="">Select Service</option>
            @foreach($services as $service)
                <option value="{{ $service->id }}" {{ old('service_id') == $service->id ? 'selected' : '' }}>{{ $service->name }} (${{ number_format($service->consultation_fee, 2) }})</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label">Appointment Date</label>
        <input type="date" name="appointment_date" class="form-control" value="{{ old('appointment_date') }}" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Appointment Time</label>
        <input type="time" name="appointment_time" class="form-control" value="{{ old('appointment_time') }}" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Status</label>
        <select name="status" class="form-control" required>
            <option value="pending" {{ old('status') == 'pending' ? 'selected' : '' }}>Pending</option>
            <option value="confirmed" {{ old('status') == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
            <option value="completed" {{ old('status') == 'completed' ? 'selected' : '' }}>Completed</option>
            <option value="cancelled" {{ old('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
        </select>
    </div>
    <button type="submit" class="btn btn-primary">Book</button>
    <a href="{{ route('appointments.index') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection
