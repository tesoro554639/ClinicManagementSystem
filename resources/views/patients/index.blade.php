@extends('layouts.app')

@section('title', 'Patients')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Patients</h2>
    <a href="{{ route('patients.create') }}" class="btn btn-primary">Add Patient</a>
</div>

<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>#</th>
            <th>Full Name</th>
            <th>Gender</th>
            <th>Contact</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse($patients as $patient)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $patient->full_name }}</td>
            <td>{{ ucfirst($patient->gender) }}</td>
            <td>{{ $patient->contact }}</td>
            <td>
                <a href="{{ route('patients.show', $patient) }}" class="btn btn-sm btn-info">View</a>
                <a href="{{ route('patients.edit', $patient) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('patients.destroy', $patient) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="5" class="text-center">No patients found.</td>
        </tr>
        @endforelse
    </tbody>
</table>

{{ $patients->links() }}
@endsection
