<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Course;
use App\Models\CourseStudent;
use App\Models\SubscribeTransaction;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        // Ambil user yang sedang login
        $user = Auth::user();

        // Inisialisasi query Course
        $courseQuery = Course::query();

        // Jika user adalah guru
        if ($user->role === 'teacher') {
            // Filter course yang dibuat oleh guru tersebut
            $courseQuery->whereHas('teacher', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            });

            // Hitung jumlah siswa unik yang mendaftar ke kursus milik guru tersebut
            $students = CourseStudent::whereIn('course_id', $courseQuery->select('id'))
                ->distinct('user_id')
                ->count('user_id');
        } else {
            // Jika bukan guru, hitung semua siswa unik dari semua kursus
            $students = CourseStudent::distinct('user_id')
                ->count('user_id');
        }

        // Hitung jumlah kursus berdasarkan query yang sudah difilter (jika guru maka hanya miliknya)
        $courses = $courseQuery->count();

        // Hitung total kategori
        $categories = Category::count();

        // Hitung total transaksi berlangganan
        $transactions = SubscribeTransaction::count();

        // Hitung total guru
        $teachers = Teacher::count();

        // Kirim data ke view `dashboard.blade.php`
        return view('dashboard', compact('categories', 'courses', 'transactions', 'students', 'teachers'));
    }
}