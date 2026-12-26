@extends('layouts.layout1')

@section('title', 'Teacher Details')

@section('content')
    <dl class="row">
        <dt class="col-sm-3">ID</dt>
        <dd class="col-sm-9">{{ $teacher->id }}</dd>

        <dt class="col-sm-3">Full Name</dt>
        <dd class="col-sm-9">{{ $teacher->full_name }}</dd>

        <dt class="col-sm-3">Gender</dt>
        <dd class="col-sm-9">{{ $teacher->gender }}</dd>

        <dt class="col-sm-3">Telephone</dt>
        <dd class="col-sm-9">{{ $teacher->tel }}</dd>
    </dl>

    <a href="{{ route('teachers.edit', $teacher) }}" class="btn btn-primary">Edit</a>
    <a href="{{ route('teachers.index') }}" class="btn btn-secondary">Back</a>
@endsection
