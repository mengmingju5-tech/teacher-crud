@extends('layouts.layout1')

@section('title', 'Add Teacher')

@section('content')
    <form method="POST" action="{{ route('teachers.store') }}">
        @csrf
        <div class="mb-3">
            <label for="full_name" class="form-label">Full Name</label>
            <input
                type="text"
                name="full_name"
                id="full_name"
                value="{{ old('full_name') }}"
                class="form-control @error('full_name') is-invalid @enderror"
                required
                maxlength="128"
            >
            @error('full_name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="gender" class="form-label">Gender</label>
            <input
                type="text"
                name="gender"
                id="gender"
                value="{{ old('gender') }}"
                class="form-control @error('gender') is-invalid @enderror"
                required
                maxlength="10"
            >
            @error('gender')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="tel" class="form-label">Telephone</label>
            <input
                type="tel"
                name="tel"
                id="tel"
                value="{{ old('tel') }}"
                class="form-control @error('tel') is-invalid @enderror"
                required
                maxlength="20"
            >
            @error('tel')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <button type="submit" class="btn btn-primary">Save</button>
        <a href="{{ route('teachers.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
@endsection
