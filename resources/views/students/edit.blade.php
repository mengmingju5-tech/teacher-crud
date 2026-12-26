@extends('layouts.layout1')
@section('title', 'កែប្រែទិន្នន័យនិស្សិត')
@section('content')
  <form method="POST" action="{{  route('students.update', $student->id)  }}" enctype="multipart/form-data">
    @method('put')
    @csrf
    <div class="mb-3">
      <label for="full_name_text" class="form-label">Full Name</label>
      <input type="text" value="{{ $student->full_name }}" name="full_name" placeholder="Enter Full Name"
        class="form-control" id="full_name_text">
    </div>
    @if ($student->image)
      <div class="mb-2">
        <label>Current Image:</label><br><img src="{{ asset('storage/' . $student->image) }}" width="300">
      </div>
    @else No Image
    @endif
    <div class="mb-3">
      <label>Upload New Image:</label>
      <input type="file" name="image" class="form-control" accept="image/*" required>
    </div>
    <button type="submit" class="btn btn-primary">SAVE</button>
  </form>

@endsection
