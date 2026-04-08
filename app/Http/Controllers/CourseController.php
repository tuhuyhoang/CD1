<?php

namespace App\Http\Controllers;

use App\Http\Requests\CourseRequest;
use App\Models\Course;
use App\Models\Student;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function dashboard()
    {
        $totalCourses = Course::count();
        $totalStudents = Student::count();

        $totalRevenue = Course::withCount('enrollments')
            ->get()
            ->sum(fn($course) => $course->price * $course->enrollments_count);

        $topCourse = Course::withCount('enrollments')
            ->orderByDesc('enrollments_count')
            ->first();

        $latestCourses = Course::latest()->take(5)->get();

        $courseStats = Course::withCount('enrollments')
            ->with('enrollments')
            ->get()
            ->map(function ($course) {
                return [
                    'name' => $course->name,
                    'students' => $course->enrollments_count,
                    'revenue' => $course->price * $course->enrollments_count,
                ];
            });

        return view('dashboard', compact(
            'totalCourses',
            'totalStudents',
            'totalRevenue',
            'topCourse',
            'latestCourses',
            'courseStats'
        ));
    }

    public function index(Request $request)
    {
        $query = Course::with('lessons', 'enrollments')
            ->withCount(['lessons', 'enrollments']);

        // Tìm kiếm theo tên
        if ($request->filled('name')) {
            $query->where('name', 'like', '%' . $request->name . '%');
        }

        // Lọc theo trạng thái
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Lọc theo giá
        if ($request->filled('price_min') && $request->filled('price_max')) {
            $query->priceBetween($request->price_min, $request->price_max);
        }

        // Sắp xếp
        $sortBy = $request->get('sort_by', 'created_at');
        $sortDir = $request->get('sort_dir', 'desc');

        if ($sortBy === 'enrollments_count') {
            $query->orderBy('enrollments_count', $sortDir);
        } else {
            $query->orderBy($sortBy, $sortDir);
        }

        $courses = $query->paginate(10)->withQueryString();

        return view('courses.index', compact('courses'));
    }

    public function create()
    {
        return view('courses.create');
    }

    public function store(CourseRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('courses', 'public');
        }

        Course::create($data);

        return redirect()->route('courses.index')
            ->with('success', 'Thêm khóa học thành công!');
    }

    public function edit(Course $course)
    {
        return view('courses.edit', compact('course'));
    }

    public function update(CourseRequest $request, Course $course)
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('courses', 'public');
        }

        $course->update($data);

        return redirect()->route('courses.index')
            ->with('success', 'Cập nhật khóa học thành công!');
    }

    public function destroy(Course $course)
    {
        $course->delete();
        return back()->with('success', 'Xóa khóa học thành công! Khóa học đã được chuyển vào thùng rác.');
    }

    public function trashed()
    {
        $courses = Course::onlyTrashed()->paginate(10);
        return view('courses.trashed', compact('courses'));
    }

    public function restore($id)
    {
        Course::withTrashed()->findOrFail($id)->restore();
        return back()->with('success', 'Khôi phục khóa học thành công!');
    }
}
