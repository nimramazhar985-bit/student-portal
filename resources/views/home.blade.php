@extends('layouts.app')

@section('content')
<div class="text-center p-5 bg-white shadow rounded">
    <h1>Welcome to Student Management Portal</h1>
    <p class="text-muted">Manage students easily using Laravel</p>

    <a href="{{ route('students.index') }}" class="btn btn-primary">
        View Students
    </a>
</div>
@endsection