@extends('layouts.layout1')
@section('title', 'បញ្ជីនិស្សិត')
@section('content')
    <a href="{{ route('students.create') }}" class="btn btn-info">Add Student</a>
    <table class="table table-hover">
        <thead class="table-primary">
            <th class = "col-2">Id</th>
            <th>Name</th>
            <th>Image</th>
            <th class="col-3">Actions</th>
        </thead>
        <tbody>
            @foreach ($students as $s)
                <tr>
                <td>{{  $s->id }}</td>
                <td>{{  $s->full_name }}</td>
                <td>
                    
            @if ($s->image)
              <img src="{{ asset('storage/' . $s->image) }}" width="80">
            @else
              <img src="{{ asset('storage/students/blank.png') }}" width="80">
            @endif
          </td>
          <td>
             <a href="{{ route('students.edit', $s->id) }}" class="btn btn-primary">Edit</a>
                    <form method="POST" action="{{ route('students.destroy', $s->id) }}" style="display:inline">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-delete" type="button">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    {{ $students->links('pagination::bootstrap-4')   }}
    @endsection