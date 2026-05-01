@extends('layouts.app')

@section('title', 'Edit Transaction')

@section('content')
<h2>Edit Transaction</h2>

<div class="card mb-3">
    <div class="card-body">
        <p><strong>Patient:</strong> {{ $transaction->appointment->patient->full_name }}</p>
        <p><strong>Service:</strong> {{ $transaction->appointment->service->name }}</p>
        <p><strong>Total Amount:</strong> ${{ number_format($transaction->total_amount, 2) }}</p>
    </div>
</div>

<form action="{{ route('transactions.update', $transaction) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label class="form-label">Amount Paid</label>
        <input type="number" step="0.01" name="amount_paid" class="form-control" value="{{ $transaction->amount_paid }}" required>
        <small class="text-muted">Balance will be auto-calculated: ${{ number_format($transaction->total_amount, 2) }} - Amount Paid</small>
    </div>
    <button type="submit" class="btn btn-primary">Update</button>
    <a href="{{ route('transactions.index') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection
