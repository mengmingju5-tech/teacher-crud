@extends('layouts.layout1')

@section('title', 'Teachers List')

@section('content')
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <a href="{{ route('teachers.create') }}" class="btn btn-primary mb-3">Add Teacher</a>

    <table class="table table-hover">
        <thead class="table-primary">
            <tr>
                <th scope="col">ID</th>
                <th scope="col">Full Name</th>
                <th scope="col">Gender</th>
                <th scope="col">Telephone</th>
                <th scope="col">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($teachers as $teacher)
                <tr>
                    <td>{{ $teacher->id }}</td>
                    <td>{{ $teacher->full_name }}</td>
                    <td>{{ $teacher->gender }}</td>
                    <td>{{ $teacher->tel }}</td>
                    <td>
                        <a href="{{ route('teachers.show', $teacher) }}" class="btn btn-info">View</a>
                        <a href="{{ route('teachers.edit', $teacher) }}" class="btn btn-primary">Edit</a>
                        <a href="{{ route('teachers.delete', $teacher) }}" class="btn btn-danger">Delete</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">No teachers found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
