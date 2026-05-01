<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Appointment;
use App\Models\Service;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index()
    {
        $transactions = Transaction::with('appointment.patient', 'appointment.service')->latest()->paginate(10);
        return view('transactions.index', compact('transactions'));
    }

    public function create()
    {
        $appointments = Appointment::with('service')->whereDoesntHave('transaction')->get();
        return view('transactions.create', compact('appointments'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'appointment_id' => 'required|exists:appointments,id|unique:transactions',
            'amount_paid' => 'required|numeric|min:0'
        ]);

        $appointment = Appointment::with('service')->findOrFail($validated['appointment_id']);
        $totalAmount = $appointment->service->consultation_fee;
        $balance = $totalAmount - $validated['amount_paid'];
        
        $status = 'unpaid';
        if ($balance <= 0) {
            $status = 'paid';
        } elseif ($validated['amount_paid'] > 0) {
            $status = 'partial';
        }

        Transaction::create([
            'appointment_id' => $validated['appointment_id'],
            'total_amount' => $totalAmount,
            'amount_paid' => $validated['amount_paid'],
            'balance' => $balance,
            'status' => $status
        ]);

        return redirect()->route('transactions.index')->with('success', 'Transaction created successfully.');
    }

    public function show(string $id)
    {
        $transaction = Transaction::with('appointment.patient', 'appointment.service')->findOrFail($id);
        return view('transactions.show', compact('transaction'));
    }

    public function edit(string $id)
    {
        $transaction = Transaction::findOrFail($id);
        return view('transactions.edit', compact('transaction'));
    }

    public function update(Request $request, string $id)
    {
        $transaction = Transaction::findOrFail($id);
        
        $validated = $request->validate([
            'amount_paid' => 'required|numeric|min:0'
        ]);

        $totalAmount = $transaction->total_amount;
        $balance = $totalAmount - $validated['amount_paid'];
        
        $status = 'unpaid';
        if ($balance <= 0) {
            $status = 'paid';
        } elseif ($validated['amount_paid'] > 0) {
            $status = 'partial';
        }

        $transaction->update([
            'amount_paid' => $validated['amount_paid'],
            'balance' => $balance,
            'status' => $status
        ]);

        return redirect()->route('transactions.index')->with('success', 'Transaction updated successfully.');
    }

    public function destroy(string $id)
    {
        $transaction = Transaction::findOrFail($id);
        $transaction->delete();
        return redirect()->route('transactions.index')->with('success', 'Transaction deleted successfully.');
    }
}
