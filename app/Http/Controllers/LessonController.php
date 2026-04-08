<?php

namespace App\Http\Controllers;

use App\Models\Lesson;
use App\Models\Course;
use Illuminate\Http\Request;

class LessonController extends Controller
{
    public function index(Request $request)
    {
        $courses = Course::all();

        $query = Lesson::with('course')->orderBy('order');

        if ($request->filled('course_id')) {
            $query->where('course_id', $request->course_id);
        }

        $lessons = $query->get();

        return view('lessons.index', compact('lessons', 'courses'));
    }

    public function create()
    {
        $courses = Course::all();

        return view('lessons.create', compact('courses'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'course_id' => 'required|exists:courses,id',
            'title' => 'required|max:255',
            'content' => 'required',
            'video_url' => 'nullable|url',
            'order' => 'required|integer|min:1'
        ]);

        Lesson::create($request->all());

        return redirect()
            ->route('lessons.index')
            ->with('success', 'Thêm bài học thành công!');
    }

    public function edit(Lesson $lesson)
    {
        $courses = Course::all();

        return view('lessons.edit', compact('lesson', 'courses'));
    }

    public function update(Request $request, Lesson $lesson)
    {
        $request->validate([
            'course_id' => 'required|exists:courses,id',
            'title' => 'required|max:255',
            'content' => 'required',
            'video_url' => 'nullable|url',
            'order' => 'required|integer|min:1'
        ]);

        $lesson->update($request->all());

        return redirect()
            ->route('lessons.index')
            ->with('success', 'Cập nhật bài học thành công!');
    }

    public function destroy(Lesson $lesson)
    {
        $lesson->delete();

        return back()->with('success', 'Xóa bài học thành công!');
    }
}
