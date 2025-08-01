<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSubscribeTransactionRequest;
use App\Models\Category;
use App\Models\Course;
use App\Models\CourseVideo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\SubscribeTransaction;

class FrontController extends Controller
{
    public function index()
    {
        $course = Course::with(['category','teacher','students'])->orderByDesc('id')->get();
        return view('front.index', compact('course'));
    }

    public function details(Course $course)
    {
        return view('front.details', compact('course'));
    }

    public function pricing()
    {
        if ($user->hasActiveSubscription()) {
            return redirect()->route('front.index');
        }
        return view('front.pricing');
    }

    public function category(Category $category)
    {
        $courses = $category->courses()->get();
        return view('front.category',compact('courses'));
    }


    public function checkout()
    {
        if ($user->hasActiveSubscription()) {
            return redirect()->route('front.index');
        }
        return view('front.checkout');
    }

    public function checkout_store(StoreSubscribeTransactionRequest $request)
    {
        $user = Auth::user();

        // Hanya boleh checkout jika BELUM punya langganan aktif
        if ($user->hasActiveSubscription()) {
            return redirect()->route('front.index');
        }

        DB::transaction(function () use ($request, $user) {
            $validated = $request->validated();

            if ($request->hasFile('proof')) {
                $proofPath = $request->file('proof')->store('proofs', 'public');
                $validated['proof'] = $proofPath;
            }

            $validated['user_id'] = $user->id;
            $validated['total_amount'] = 429000;
            $validated['is_paid'] = false;

            SubscribeTransaction::create($validated);
        });

        return redirect()->route('dashboard');

    }

    public function learning(Course $course, CourseVideo $courseVideoId)
    {
        $user = Auth::user();
        
        if (!$user->hasActiveSubscription) {
            return redirect()->route('front.pricing');
        }

        $video = $course->course_videos->firstWhere('id',$courseVideoId);

        $user->course()->syncWithoutDetaching($course->id);

        return view('front.learning', compact('course','video'));
    }
    
}