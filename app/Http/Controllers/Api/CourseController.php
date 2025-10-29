<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CourseController extends Controller
{
   public function index(Request $request)
{
    $query = Course::orderByDesc('created_at'); 
    
    if ($request->has('search')) {
        $search = $request->search;
        $query->where(function ($q) use ($search) {
            $q->where('title', 'like', "%{$search}%")
              ->orWhere('description', 'like', "%{$search}%");
        });
    }

    $courses = $query->paginate(10);
    $courses->makeHidden(['created_at', 'updated_at']);

    return response()->json([
        'status' => 200,
        'message' => 'All courses fetched successfully.',
        'current_page' => $courses->currentPage(),
        'per_page' => $courses->perPage(),
        'total' => $courses->total(),
        'data' => $courses->items() 
    ], 200);
}


public function show($id)
{
    $course = Course::find($id);

    if (!$course) {
        return response()->json([
            'status' => 200,
            'message' => 'No data found',
            'data' => null
        ], 200);
    }
    $course->makeHidden(['created_at', 'updated_at']);

    return response()->json([
        'status' => 200,
        'message' => 'Success',
        'data' => $course
    ], 200);
}


    public function store(Request $request)
    {
        $request->validate([
            'title' => ['required', 'string', 'max:255', 'unique:courses'],
            'description' => ['required', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
        ]);

        $course = Course::create($request->all());

        return response()->json([
            'status' => 200,
            'message' => 'Course created successfully.',
        ], 201);
    }

     public function update(Request $request, $id)
    {
        $course = Course::find($id);
        if (!$course) {
            return response()->json([
                'status' => 404,
                'message' => 'Course data not found.',
            ], 404);
        }
    
        $request->validate([
            'title' => ['required', 'string', 'max:255', Rule::unique('courses')->ignore($course->id)],
            'description' => ['required', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
        ]);

        $course->update($request->all());

        return response()->json([
            'status' => 200,
            'message' => 'Course updated successfully.',
        ]);
    }

    public function destroy($id)
    {        
        $course = Course::find($id);
        if (!$course) {
            return response()->json([
                'status' => 404,
                'message' => 'Course data not found.',
            ], 404);
        }
        $course->delete();
        return response()->json([
            'status' => 200,
            'message' => 'Course deleted successfully.'
        ]);
    }
}