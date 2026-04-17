@extends('layouts.app')

@section('title', 'Student Dashboard')

@section('content')
<div class="container">
    <h1 class="mb-4">Welcome, {{ Auth::user()->name }}!</h1>
    
    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <h5 class="card-title">Enrolled Courses</h5>
                    <h2>{{ $enrolledCourses->count() }}</h2>
                </div>
            </div>
        </div>
        
        <div class="col-md-4 mb-4">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <h5 class="card-title">Attendance Rate</h5>
                    <h2>{{ number_format($attendanceRate, 1) }}%</h2>
                </div>
            </div>
        </div>
        
        <div class="col-md-4 mb-4">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <h5 class="card-title">Pending Assignments</h5>
                    <h2>{{ $recentAssignments->where('status', '!=', 'graded')->count() }}</h2>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">My Courses</div>
                <div class="card-body">
                    @foreach($enrolledCourses as $course)
                        <div class="mb-3">
                            <h5>{{ $course->title }}</h5>
                            <p>{{ $course->description }}</p>
                            <div class="progress">
                                <div class="progress-bar" style="width: {{ $course->pivot->progress }}%">
                                    {{ $course->pivot->progress }}%
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">Recent Activity</div>
                <div class="card-body">
                    <ul class="list-unstyled">
                        @foreach($recentAssignments as $submission)
                            <li class="mb-2">
                                <strong>{{ $submission->assignment->title }}</strong>
                                <br>
                                <small>Submitted: {{ $submission->submitted_at->diffForHumans() }}</small>
                                @if($submission->score)
                                    <br>
                                    <span class="badge bg-success">Score: {{ $submission->score }}</span>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection