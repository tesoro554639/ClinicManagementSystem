@extends('layouts.app')

@section('title', 'Doctors')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Doctors</h2>
    <a href="{{ route('doctors.create') }}" class="btn btn-primary">Add Doctor</a>
</div>

<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>#</th>
            <th>Full Name</th>
            <th>Specialization</th>
            <th>Schedule</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse($doctors as $doctor)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $doctor->full_name }}</td>
            <td>{{ $doctor->specialization }}</td>
            <td>{{ $doctor->schedule_days }} ({{ $doctor->schedule_time_start }} - {{ $doctor->schedule_time_end }})</td>
            <td>
                <a href="{{ route('doctors.show', $doctor) }}" class="btn btn-sm btn-info">View</a>
                <a href="{{ route('doctors.edit', $doctor) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('doctors.destroy', $doctor) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="5" class="text-center">No doctors found.</td>
        </tr>
        @endforelse
    </tbody>
</table>

{{ $doctors->links() }}
@endsection
