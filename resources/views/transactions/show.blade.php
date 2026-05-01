@extends('layouts.app')

@section('title', 'Transaction Details')

@section('content')
<h2>Transaction Details</h2>

<div class="card">
    <div class="card-body">
        <h5 class="card-title">Transaction #{{ $transaction->id }}</h5>
        <hr>
        <h6>Patient Information</h6>
        <p><strong>Patient:</strong> {{ $transaction->appointment->patient->full_name }}</p>
        <p><strong>Doctor:</strong> {{ $transaction->appointment->doctor->full_name }}</p>
        <hr>
        <h6>Service Information</h6>
        <p><strong>Service:</strong> {{ $transaction->appointment->service->name }}</p>
        <p><strong>Appointment Date:</strong> {{ $transaction->appointment->appointment_date }}</p>
        <p><strong>Appointment Time:</strong> {{ $transaction->appointment->appointment_time }}</p>
        <hr>
        <h6>Payment Information</h6>
        <p><strong>Total Amount:</strong> ${{ number_format($transaction->total_amount, 2) }}</p>
        <p><strong>Amount Paid:</strong> ${{ number_format($transaction->amount_paid, 2) }}</p>
        <p><strong>Balance:</strong> ${{ number_format($transaction->balance, 2) }}</p>
        <p><strong>Status:</strong> <span class="badge bg-{{ $transaction->status == 'paid' ? 'success' : ($transaction->status == 'partial' ? 'warning' : 'danger') }}">{{ ucfirst($transaction->status) }}</span></p>
    </div>
</div>

<a href="{{ route('transactions.index') }}" class="btn btn-secondary mt-3">Back to List</a>
@endsection
