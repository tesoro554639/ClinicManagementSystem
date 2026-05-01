@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-3 mb-4">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <h5 class="card-title">Total Patients</h5>
                <h2>{{ \App\Models\Patient::count() }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-4">
        <div class="card bg-success text-white">
            <div class="card-body">
                <h5 class="card-title">Total Doctors</h5>
                <h2>{{ \App\Models\Doctor::count() }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-4">
        <div class="card bg-info text-white">
            <div class="card-body">
                <h5 class="card-title">Today's Appointments</h5>
                <h2>{{ \App\Models\Appointment::whereDate('appointment_date', today())->count() }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-4">
        <div class="card bg-warning text-white">
            <div class="card-body">
                <h5 class="card-title">Pending Appointments</h5>
                <h2>{{ \App\Models\Appointment::where('status', 'pending')->count() }}</h2>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h5>Appointment Status Summary</h5>
            </div>
            <div class="card-body">
                <ul class="list-group">
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        Pending
                        <span class="badge bg-warning rounded-pill">{{ \App\Models\Appointment::where('status', 'pending')->count() }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        Confirmed
                        <span class="badge bg-primary rounded-pill">{{ \App\Models\Appointment::where('status', 'confirmed')->count() }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        Completed
                        <span class="badge bg-success rounded-pill">{{ \App\Models\Appointment::where('status', 'completed')->count() }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        Cancelled
                        <span class="badge bg-danger rounded-pill">{{ \App\Models\Appointment::where('status', 'cancelled')->count() }}</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h5>Recent Appointments</h5>
            </div>
            <div class="card-body">
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>Patient</th>
                            <th>Doctor</th>
                            <th>Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach(\App\Models\Appointment::with(['patient', 'doctor'])->latest()->take(5)->get() as $appointment)
                        <tr>
                            <td>{{ $appointment->patient->full_name }}</td>
                            <td>{{ $appointment->doctor->full_name }}</td>
                            <td>{{ $appointment->appointment_date }}</td>
                            <td><span class="badge bg-{{ $appointment->status == 'pending' ? 'warning' : ($appointment->status == 'confirmed' ? 'primary' : ($appointment->status == 'completed' ? 'success' : 'danger')) }}">{{ ucfirst($appointment->status) }}</span></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
