<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Models\Enrollment;
use App\Models\Course;

class EnrollmentController extends Controller
{
    public function enroll(Request $request, $courseId)
    {
        $course = Course::findOrFail($courseId);


        if (Enrollment::where('user_id', $request->user()->id)
            ->where('course_id', $courseId)
            ->exists()
        ) {
            return response()->json(['message' => 'Already enrolled'], 400);
        }

        Enrollment::create([
            'user_id' => $request->user()->id,
            'course_id' => $courseId,
        ]);

        return response()->json(['message' => 'Enrolled successfully']);
    }

    public function myCourses(Request $request)
    {
        $user = $request->user();

        $courses = $user->courses()->paginate(10);

        return response()->json($courses);
    }
}
