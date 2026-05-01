@extends('layouts.app')

@section('title', 'Create Transaction')

@section('content')
<h2>Create Transaction</h2>

<form action="{{ route('transactions.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label class="form-label">Appointment</label>
        <select name="appointment_id" class="form-control" required>
            <option value="">Select Appointment</option>
            @foreach($appointments as $appointment)
                <option value="{{ $appointment->id }}" {{ old('appointment_id') == $appointment->id ? 'selected' : '' }}>
                    {{ $appointment->patient->full_name }} - {{ $appointment->service->name }} (${{ number_format($appointment->service->consultation_fee, 2) }})
                </option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label">Amount Paid</label>
        <input type="number" step="0.01" name="amount_paid" class="form-control" value="{{ old('amount_paid') }}" required>
        <small class="text-muted">Total will be auto-calculated from service fee. Balance = Total - Amount Paid</small>
    </div>
    <button type="submit" class="btn btn-primary">Create</button>
    <a href="{{ route('transactions.index') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection
