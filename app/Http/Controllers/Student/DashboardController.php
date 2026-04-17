<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $enrolledCourses = $user->courses()->wherePivot('status', 'active')->get();
        $recentAssignments = $user->submissions()->with('assignment')->latest()->take(5)->get();
        $attendanceRate = $user->attendances()->where('status', 'present')->count() / max($user->attendances()->count(), 1) * 100;
        
        return view('student.dashboard', compact('enrolledCourses', 'recentAssignments', 'attendanceRate'));
    }
}