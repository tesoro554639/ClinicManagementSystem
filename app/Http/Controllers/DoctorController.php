<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use Illuminate\Http\Request;

class DoctorController extends Controller
{
    public function index()
    {
        $doctors = Doctor::latest()->paginate(10);
        return view('doctors.index', compact('doctors'));
    }

    public function create()
    {
        return view('doctors.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'specialization' => 'required|string|max:255',
            'qualifications' => 'required|string',
            'schedule_days' => 'required|string|max:255',
            'schedule_time_start' => 'required|date_format:H:i',
            'schedule_time_end' => 'required|date_format:H:i|after:schedule_time_start'
        ]);

        Doctor::create($validated);
        return redirect()->route('doctors.index')->with('success', 'Doctor created successfully.');
    }

    public function show(string $id)
    {
        $doctor = Doctor::findOrFail($id);
        return view('doctors.show', compact('doctor'));
    }

    public function edit(string $id)
    {
        $doctor = Doctor::findOrFail($id);
        return view('doctors.edit', compact('doctor'));
    }

    public function update(Request $request, string $id)
    {
        $doctor = Doctor::findOrFail($id);
        
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'specialization' => 'required|string|max:255',
            'qualifications' => 'required|string',
            'schedule_days' => 'required|string|max:255',
            'schedule_time_start' => 'required|date_format:H:i',
            'schedule_time_end' => 'required|date_format:H:i|after:schedule_time_start'
        ]);

        $doctor->update($validated);
        return redirect()->route('doctors.index')->with('success', 'Doctor updated successfully.');
    }

    public function destroy(string $id)
    {
        $doctor = Doctor::findOrFail($id);
        $doctor->delete();
        return redirect()->route('doctors.index')->with('success', 'Doctor deleted successfully.');
    }
}
