<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Enrollment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnrollmentController extends Controller
{
     public function enroll(int $id)
    {
        $user = Auth::user();
        
        $course = Course::find($id);

        if (!$course) {
            return response()->json([
                'status' => 404,
                'message' => 'Course not found.'
            ], 404); 
        }
        if (Enrollment::where('user_id', $user->id)->where('course_id', $id)->exists()) {
            return response()->json([
                'status' => 409,
                'message' => 'You are already enrolled in this course.'], 409); 
        }
        $enrollment = Enrollment::create([
            'user_id' => $user->id,
            'course_id' => $id,
        ]);

        return response()->json([
            'status' => 200, 
            'message' => 'Successfully enrolled in ' . $course->title,
        ], 201);
    }

     public function myCourses()
    {
        $user = Auth::user();
        
        $enrolledCourses = $user->enrollments()->with('course')->get()->map(function ($enrollment) {
         return $enrollment->course->makeHidden(['created_at', 'updated_at']);

        });

        return response()->json([
            'status' => 200,
            'message' => 'Successfully fetched ' . $enrolledCourses->count() . ' enrolled courses.',
            'courses' => $enrolledCourses
        ], 200);
    }
}