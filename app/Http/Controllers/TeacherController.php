<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTeacherRequest;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class TeacherController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $teachers = Teacher::orderBy('id', 'desc')->get();

        return view('admin.teachers.index', [
            'teachers' => $teachers
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.teachers.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTeacherRequest $request)
    {
        $validated = $request->validated();

        $user = User::where('email', $validated['email'])->first();

        if (!$user) {
            return back()->withErrors([
                'email' => 'User dengan email tersebut tidak ditemukan.'
            ]);
        }

        if ($user->hasRole('teacher')) {
            return back()->withErrors([
                'email' => 'User ini sudah memiliki role teacher.'
            ]);
        }

        DB::transaction(function () use ($user, $validated) {
            $validated['user_id'] = $user->id;
            $validated['is_active'] = true;

            Teacher::create($validated);

            if ($user->hasRole('student')) {
                $user->removeRole('student');
            }

            $user->assignRole('teacher');
        });

        return redirect()
            ->route('admin.teachers.index')
            ->with('success', 'Teacher successfully created.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Teacher $teacher)
    {
        return view('admin.teachers.show', [
            'teacher' => $teacher
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Teacher $teacher)
    {
        return view('admin.teachers.edit', [
            'teacher' => $teacher
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StoreTeacherRequest $request, Teacher $teacher)
    {
        $validated = $request->validated();

        $user = User::where('email', $validated['email'])->first();

        if (!$user) {
            return back()->withErrors([
                'email' => 'User dengan email tersebut tidak ditemukan.'
            ]);
        }

        if ($user->hasRole('teacher') && $user->id !== $teacher->user_id) {
            return back()->withErrors([
                'email' => 'User ini sudah memiliki role teacher.'
            ]);
        }

        DB::transaction(function () use ($user, $teacher, $validated) {
            $validated['user_id'] = $user->id;

            $teacher->update($validated);

            if ($user->hasRole('student')) {
                $user->removeRole('student');
            }

            if (!$user->hasRole('teacher')) {
                $user->assignRole('teacher');
            }
        });

        return redirect()
            ->route('admin.teachers.index')
            ->with('success', 'Teacher successfully updated.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Teacher $teacher)
    {
        DB::transaction(function () use ($teacher) {
            $user = $teacher->user;

            $teacher->delete();

            // Optional: jika ingin menghapus role teacher
            if ($user && $user->hasRole('teacher')) {
                $user->removeRole('teacher');
                $user->assignRole('student'); // opsional, tergantung kebutuhan
            }
        });

        return redirect()
            ->route('admin.teachers.index')
            ->with('success', 'Teacher successfully deleted.');
    }
}