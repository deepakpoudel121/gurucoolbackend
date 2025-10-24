<?php

namespace App\Http\Controllers;

use App\Models\Lesson;
use App\Models\Course;
use Illuminate\Http\Request;

class LessonController extends Controller
{
    public function index()
    {
        $lessons = Lesson::with('course')->paginate(15);
        return view('admin.lessons.index', compact('lessons'));
    }

    public function create()
    {
        $courses = Course::all();
        return view('admin.lessons.create', compact('courses'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'course_id' => 'required|exists:courses,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'video_url' => 'nullable|url',
            'duration_minutes' => 'nullable|integer',
            'order_index' => 'nullable|integer',
            'lesson_type' => 'required|in:video,quiz,assignment,reading',
            'content' => 'nullable|string',
            'is_preview' => 'nullable|boolean',
        ]);

        $validated['is_preview'] = $request->has('is_preview');

        Lesson::create($validated);

        return redirect()->route('lessons.index')->with('success', 'Lesson created successfully.');
    }

    public function edit(Lesson $lesson)
    {
        $courses = Course::all();
        return view('admin.lessons.edit', compact('lesson', 'courses'));
    }

    public function update(Request $request, Lesson $lesson)
    {
        $validated = $request->validate([
            'course_id' => 'required|exists:courses,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'video_url' => 'nullable|url',
            'duration_minutes' => 'nullable|integer',
            'order_index' => 'nullable|integer',
            'lesson_type' => 'required|in:video,quiz,assignment,reading',
            'content' => 'nullable|string',
            'is_preview' => 'nullable|boolean',
        ]);

        $validated['is_preview'] = $request->has('is_preview');

        $lesson->update($validated);

        return redirect()->route('lessons.index')->with('success', 'Lesson updated successfully.');
    }

    public function destroy(Lesson $lesson)
    {
        $lesson->delete();
        return redirect()->route('lessons.index')->with('success', 'Lesson deleted successfully.');
    }
}
