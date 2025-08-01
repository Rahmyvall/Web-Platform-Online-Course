<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\CourseVideo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CourseVideoController extends Controller
{
    /**
     * Tampilkan daftar video.
     */
    public function index()
    {
        $courseVideos = CourseVideo::with('course')->latest()->paginate(10);
        return view('admin.course_videos.index', compact('courseVideos'));
    }

    /**
     * Tampilkan form tambah video ke sebuah course.
     */
    public function create(Course $course)
    {
        return view('admin.course_videos.create', compact('course'));
    }

    /**
     * Simpan video baru.
     */
    public function store(Request $request, Course $course)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'video_url' => 'required|url',
            'path_video' => 'nullable|file|mimetypes:video/mp4,video/x-msvideo,video/quicktime|max:51200', // 50MB
            'manual_path_video' => 'nullable|string|max:255',
        ]);

        $videoPath = null;

        // Jika user upload file
        if ($request->hasFile('path_video')) {
            $videoPath = $request->file('path_video')->store('videos', 'public');
        }
        // Jika user input path manual
        elseif ($request->filled('manual_path_video')) {
            $videoPath = $request->input('manual_path_video');
        }

        CourseVideo::create([
            'name' => $validated['name'],
            'video_url' => $validated['video_url'],
            'path_video' => $videoPath,
            'course_id' => $course->id,
        ]);

        return redirect()
            ->route('admin.courses.show', $course->id)
            ->with('success', 'Video berhasil ditambahkan!');
    }

    /**
     * Tampilkan detail video.
     */
    public function show(CourseVideo $course_video)
    {
        return view('admin.course_videos.show', ['video' => $course_video]);
    }

    /**
     * Tampilkan form edit video.
     */
    public function edit(CourseVideo $course_video)
    {
        return view('admin.course_videos.edit', ['video' => $course_video]);
    }

    /**
     * Update video yang dipilih.
     */
    public function update(Request $request, CourseVideo $course_video)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'video_url' => 'required|url',
            'path_video' => 'nullable|file|mimetypes:video/mp4,video/x-msvideo,video/quicktime|max:51200',
            'manual_path_video' => 'nullable|string|max:255',
        ]);

        $videoPath = $course_video->path_video;

        if ($request->hasFile('path_video')) {
            // Hapus file lama jika ada
            if ($videoPath && Storage::disk('public')->exists($videoPath)) {
                Storage::disk('public')->delete($videoPath);
            }

            $videoPath = $request->file('path_video')->store('videos', 'public');
        } elseif ($request->filled('manual_path_video')) {
            $videoPath = $request->input('manual_path_video');
        }

        $course_video->update([
            'name' => $validated['name'],
            'video_url' => $validated['video_url'],
            'path_video' => $videoPath,
        ]);

        return redirect()
            ->route('admin.courses.show', $course_video->course_id)
            ->with('success', 'Video berhasil diperbarui!');
    }

    /**
     * Hapus video dari database dan storage.
     */
    public function destroy(CourseVideo $course_video)
    {
        $courseId = $course_video->course_id;
        $course_video->delete();
    
        return redirect()
            ->route('admin.courses.show', $courseId)
            ->with('success', 'Video berhasil dihapus.');
    }
}