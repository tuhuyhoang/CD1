<?php

namespace App\Http\Controllers;

use App\Models\Enrollment;
use App\Models\Course;
use App\Models\Student;
use Illuminate\Http\Request;

class EnrollmentController extends Controller
{
    public function index(Request $request)
    {
        $courses = Course::withCount('enrollments')->get();

        $query = Enrollment::with('course', 'student');

        if ($request->filled('course_id')) {
            $query->where('course_id', $request->course_id);
        }

        $enrollments = $query->latest()->get();

        $totalStudents = $enrollments->count();

        return view('enrollments.index', compact('enrollments', 'courses', 'totalStudents'));
    }

    public function create()
    {
        $courses = Course::published()->get();

        return view('enrollments.create', compact('courses'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|email',
            'course_id' => 'required|exists:courses,id'
        ]);

        $student = Student::firstOrCreate(
            ['email' => $request->email],
            ['name' => $request->name]
        );

        $exists = Enrollment::where('student_id', $student->id)
            ->where('course_id', $request->course_id)
            ->exists();

        if ($exists) {
            return back()->withInput()
                ->with('error', 'Học viên đã đăng ký khóa học này rồi!');
        }

        Enrollment::create([
            'student_id' => $student->id,
            'course_id' => $request->course_id
        ]);

        return redirect()
            ->route('enrollments.index')
            ->with('success', 'Đăng ký thành công!');
    }
}
