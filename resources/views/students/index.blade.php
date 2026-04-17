@extends('layouts.app')

@section('content')
<h2 class="mb-4">All Students</h2>

<div class="row">
    @foreach($students as $student)
        <div class="col-md-4 mb-3">
            <div class="card p-3 shadow-sm">
                <h5>{{ $student['name'] }}</h5>
                <p>{{ $student['email'] }}</p>
                <p><b>{{ $student['department'] }}</b></p>

                <a href="{{ route('students.show', $student['id']) }}" class="btn btn-outline-primary">
                    View Profile
                </a>
            </div>
        </div>
    @endforeach
</div>
@endsection