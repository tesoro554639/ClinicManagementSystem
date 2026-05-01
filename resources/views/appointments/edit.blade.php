@extends('layouts.app')

@section('title', 'Edit Appointment')

@section('content')
<h2>Edit Appointment</h2>

<form action="{{ route('appointments.update', $appointment) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label class="form-label">Patient</label>
        <select name="patient_id" class="form-control" required>
            @foreach($patients as $patient)
                <option value="{{ $patient->id }}" {{ $appointment->patient_id == $patient->id ? 'selected' : '' }}>{{ $patient->full_name }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label">Doctor</label>
        <select name="doctor_id" class="form-control" required>
            @foreach($doctors as $doctor)
                <option value="{{ $doctor->id }}" {{ $appointment->doctor_id == $doctor->id ? 'selected' : '' }}>{{ $doctor->full_name }} ({{ $doctor->specialization }})</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label">Service</label>
        <select name="service_id" class="form-control" required>
            @foreach($services as $service)
                <option value="{{ $service->id }}" {{ $appointment->service_id == $service->id ? 'selected' : '' }}>{{ $service->name }} (${{ number_format($service->consultation_fee, 2) }})</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label">Appointment Date</label>
        <input type="date" name="appointment_date" class="form-control" value="{{ $appointment->appointment_date }}" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Appointment Time</label>
        <input type="time" name="appointment_time" class="form-control" value="{{ $appointment->appointment_time }}" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Status</label>
        <select name="status" class="form-control" required>
            <option value="pending" {{ $appointment->status == 'pending' ? 'selected' : '' }}>Pending</option>
            <option value="confirmed" {{ $appointment->status == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
            <option value="completed" {{ $appointment->status == 'completed' ? 'selected' : '' }}>Completed</option>
            <option value="cancelled" {{ $appointment->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
        </select>
    </div>
    <button type="submit" class="btn btn-primary">Update</button>
    <a href="{{ route('appointments.index') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection
