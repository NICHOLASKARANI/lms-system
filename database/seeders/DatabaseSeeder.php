<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Course;
use App\Models\Enrollment;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Create Admin
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@lms.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Create Teacher
        $teacher = User::create([
            'name' => 'John Teacher',
            'email' => 'teacher@lms.com',
            'password' => Hash::make('password'),
            'role' => 'teacher',
        ]);

        // Create Students
        $student1 = User::create([
            'name' => 'Alice Student',
            'email' => 'student1@lms.com',
            'password' => Hash::make('password'),
            'role' => 'student',
            'student_id' => 'STU001',
        ]);

        $student2 = User::create([
            'name' => 'Bob Student',
            'email' => 'student2@lms.com',
            'password' => Hash::make('password'),
            'role' => 'student',
            'student_id' => 'STU002',
        ]);

        // Create Course
        $course = Course::create([
            'title' => 'Introduction to Web Development',
            'description' => 'Learn HTML, CSS, JavaScript, and Laravel',
            'teacher_id' => $teacher->id,
            'start_date' => '2024-01-15',
            'end_date' => '2024-05-15',
            'schedule' => 'Monday & Wednesday, 10:00 AM - 12:00 PM',
            'max_students' => 30,
            'status' => 'published',
        ]);

        // Enroll students
        Enrollment::create([
            'user_id' => $student1->id,
            'course_id' => $course->id,
            'status' => 'active',
        ]);

        Enrollment::create([
            'user_id' => $student2->id,
            'course_id' => $course->id,
            'status' => 'active',
        ]);
    }
}