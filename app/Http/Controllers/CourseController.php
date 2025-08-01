<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCourseRequest;
use App\Http\Requests\UpdateCourseRequest;
use App\Models\Course;
use App\Models\Category;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class CourseController extends Controller
{
    /**
     * Tampilkan daftar semua course.
     */
    public function index()
    {
        $user = Auth::user();

        $query = Course::with(['category', 'teacher.user', 'students', 'course_videos'])
            ->orderByDesc('id');

        if ($user->role === 'teacher') {
            $query->whereHas('teacher', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            });
        }

        $courses = $query->paginate(10);

        return view('admin.courses.index', compact('courses'));
    }

    /**
     * Tampilkan form untuk membuat course baru.
     */
    public function create()
    {
        $teachers = Teacher::with('user')->get();
        $categories = Category::all();

        return view('admin.courses.create', compact('teachers', 'categories'));
    }

    /**
     * Simpan course baru ke database.
     */
    public function store(StoreCourseRequest $request)
    {
        $validated = $request->validated();

        $validated['slug'] = Str::slug($validated['name']);
        $validated['teacher_id'] = $request->teacher_id;

        if ($request->hasFile('thumbnail')) {
            $validated['thumbnail'] = $request->file('thumbnail')->store('thumbnails', 'public');
        }

        Course::create($validated);

        return redirect()->route('admin.courses.index')->with('success', 'Course created successfully!');
    }

    /**
     * Tampilkan detail course dan daftar video-nya.
     */
    public function show(Course $course)
    {
        $course->load(['course_videos', 'teacher.user', 'category', 'students']);

        return view('admin.courses.show', compact('course'));
    }

    /**
     * Tampilkan form edit untuk course.
     */
    public function edit(Course $course)
    {
        $course->load(['teacher.user', 'category']);
        $teachers = Teacher::with('user')->get();
        $categories = Category::all();

        return view('admin.courses.edit', compact('course', 'teachers', 'categories'));
    }

    /**
     * Update course yang sudah ada.
     */
    public function update(UpdateCourseRequest $request, Course $course)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'thumbnail' => 'nullable|image|max:2048',
            'teacher_id' => 'required|exists:teachers,id',
            'path_trailer' => 'required|string',
            'category_id' => 'nullable|exists:categories,id',
            'about' => 'nullable|string',
            'course_keypoints' => 'nullable|array',
        ]);

        if ($request->hasFile('thumbnail')) {
            $validated['thumbnail'] = $request->file('thumbnail')->store('thumbnails', 'public');
        }

        $course->update($validated);

        return redirect()->route('admin.courses.index')->with('success', 'Course updated successfully!');
    }

    /**
     * Hapus course dan relasinya.
     */
    public function destroy(Course $course)
    {
        $course->keypoints()->delete();
        $course->course_videos()->delete();
        $course->students()->detach();

        $course->delete();

        return redirect()->route('admin.courses.index')->with('success', 'Course deleted successfully!');
    }
}