@extends('layouts.app')

@section('title', 'Appointment Details')

@section('content')
<h2>Appointment Details</h2>

<div class="card">
    <div class="card-body">
        <h5 class="card-title">Appointment #{{ $appointment->id }}</h5>
        <hr>
        <p><strong>Patient:</strong> {{ $appointment->patient->full_name }}</p>
        <p><strong>Doctor:</strong> {{ $appointment->doctor->full_name }} ({{ $appointment->doctor->specialization }})</p>
        <p><strong>Service:</strong> {{ $appointment->service->name }}</p>
        <p><strong>Date:</strong> {{ $appointment->appointment_date }}</p>
        <p><strong>Time:</strong> {{ $appointment->appointment_time }}</p>
        <p><strong>Status:</strong> <span class="badge bg-{{ $appointment->status == 'pending' ? 'warning' : ($appointment->status == 'confirmed' ? 'primary' : ($appointment->status == 'completed' ? 'success' : 'danger')) }}">{{ ucfirst($appointment->status) }}</span></p>
        
        @if($appointment->transaction)
        <hr>
        <h6>Billing Information</h6>
        <p><strong>Total Amount:</strong> ${{ number_format($appointment->transaction->total_amount, 2) }}</p>
        <p><strong>Amount Paid:</strong> ${{ number_format($appointment->transaction->amount_paid, 2) }}</p>
        <p><strong>Balance:</strong> ${{ number_format($appointment->transaction->balance, 2) }}</p>
        <p><strong>Payment Status:</strong> <span class="badge bg-{{ $appointment->transaction->status == 'paid' ? 'success' : ($appointment->transaction->status == 'partial' ? 'warning' : 'danger') }}">{{ ucfirst($appointment->transaction->status) }}</span></p>
        @endif
    </div>
</div>

<a href="{{ route('appointments.index') }}" class="btn btn-secondary mt-3">Back to List</a>
@endsection
