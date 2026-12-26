@extends('layouts.layout1')
@section('title', 'ថែមទិន្នន័យនិស្សិត')
@section('content')
  <form method="POST" action="{{  route('students.store')  }}" enctype="multipart/form-data">
    @method('post')
    @csrf
    <div class="mb-3">
      <label for="full_name_text" class="form-label">Full Name</label>
      <input type="text" name="full_name" placeholder="Enter Full Name" class="form-control" id="full_name_text">
    </div>
    <div class="mb-3">
      <input type="file" name="image" class="form-control" accept="image/*" required>
    </div>
    <button type="submit" class="btn btn-primary">SAVE</button>
  </form>
@endsection
