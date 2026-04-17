@extends('layouts.app')

@section('content')
<div class="card p-4 shadow">
    <h2>Student Profile</h2>

    <p><b>ID:</b> {{ $student['id'] }}</p>
    <p><b>Name:</b> {{ $student['name'] }}</p>
    <p><b>Email:</b> {{ $student['email'] }}</p>
    <p><b>Department:</b> {{ $student['department'] }}</p>

    <a href="{{ route('students.index') }}" class="btn btn-secondary">
        Back
    </a>
</div>
@endsection