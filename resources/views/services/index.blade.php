@extends('layouts.app')

@section('title', 'Services')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Services</h2>
    <a href="{{ route('services.create') }}" class="btn btn-primary">Add Service</a>
</div>

<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>#</th>
            <th>Name</th>
            <th>Consultation Fee</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse($services as $service)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $service->name }}</td>
            <td>${{ number_format($service->consultation_fee, 2) }}</td>
            <td>
                <a href="{{ route('services.show', $service) }}" class="btn btn-sm btn-info">View</a>
                <a href="{{ route('services.edit', $service) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('services.destroy', $service) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="4" class="text-center">No services found.</td>
        </tr>
        @endforelse
    </tbody>
</table>

{{ $services->links() }}
@endsection
