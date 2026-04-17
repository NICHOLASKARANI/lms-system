<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Course;
use App\Models\Enrollment;

class DashboardController extends Controller
{
    public function index()
    {
        $teacher = Auth::user();
        $courses = $teacher->teachingCourses()->where('status', 'published')->get();
        
        $totalStudents = Enrollment::whereIn('course_id', $courses->pluck('id'))->count();
        $activeCourses = $courses->count();
        $pendingAssignments = 0; // Calculate based on your needs
        
        return view('teacher.dashboard', compact('courses', 'totalStudents', 'activeCourses', 'pendingAssignments'));
    }
}