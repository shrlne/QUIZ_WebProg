<?php

namespace App\Http\Controllers;

use App\Models\Subject;

class SubjectController extends Controller
{

    public function home()
    {
        // ambil 2 subject terbaru + relasi
        $subjects = Subject::with(['writer','category'])
                    ->latest()
                    ->get();

        // sesuaikan dengan path blade-mu
        return view('page.home', compact('subjects'));
    }

    public function index()
    {
        $subjects = \App\Models\Subject::with(['writer', 'category'])
            ->latest()
            ->get();

        return view('subject.home', compact('subjects')); // atau 'page.home' sesuai strukturmu
    }

    public function show($slug)
    {
        $subject = Subject::with(['category', 'writer'])
            ->where('slug', $slug)
            ->firstOrFail();

        return view('subject.subject-detail', compact('subject'));
    }
}
