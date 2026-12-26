@extends('layouts.layout1')

@section('title', 'Delete Teacher')

@section('content')
    <p>Are you sure you want to delete <strong>{{ $teacher->full_name }}</strong>?</p>

    <form method="POST" action="{{ route('teachers.destroy', $teacher) }}">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger">Confirm Delete</button>
        <a href="{{ route('teachers.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
@endsection
