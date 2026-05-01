@extends('layouts.app')

@section('title', 'Billing / Transactions')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Billing / Transactions</h2>
    <a href="{{ route('transactions.create') }}" class="btn btn-primary">Create Transaction</a>
</div>

<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>#</th>
            <th>Patient</th>
            <th>Service</th>
            <th>Total Amount</th>
            <th>Amount Paid</th>
            <th>Balance</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse($transactions as $transaction)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $transaction->appointment->patient->full_name }}</td>
            <td>{{ $transaction->appointment->service->name }}</td>
            <td>${{ number_format($transaction->total_amount, 2) }}</td>
            <td>${{ number_format($transaction->amount_paid, 2) }}</td>
            <td>${{ number_format($transaction->balance, 2) }}</td>
            <td><span class="badge bg-{{ $transaction->status == 'paid' ? 'success' : ($transaction->status == 'partial' ? 'warning' : 'danger') }}">{{ ucfirst($transaction->status) }}</span></td>
            <td>
                <a href="{{ route('transactions.show', $transaction) }}" class="btn btn-sm btn-info">View</a>
                <a href="{{ route('transactions.edit', $transaction) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('transactions.destroy', $transaction) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="8" class="text-center">No transactions found.</td>
        </tr>
        @endforelse
    </tbody>
</table>

{{ $transactions->links() }}
@endsection
