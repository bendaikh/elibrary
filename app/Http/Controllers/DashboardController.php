<?php

namespace App\Http\Controllers;

use App\Models\Resource;
use App\Models\WaecQuestion;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->isStudent()) {
            return $this->studentDashboard();
        } elseif ($user->isTeacher()) {
            return $this->teacherDashboard();
        } else {
            return $this->adminDashboard();
        }
    }

    private function studentDashboard()
    {
        $subjects = Resource::where('is_published', true)
            ->distinct()
            ->pluck('subject');

        $recentResources = Resource::where('is_published', true)
            ->latest()
            ->limit(6)
            ->get();

        $waecSubjects = WaecQuestion::distinct()->pluck('subject');
        $waecYears = WaecQuestion::distinct()->pluck('year')->sortDesc()->values();

        return view('dashboard.student', compact('subjects', 'recentResources', 'waecSubjects', 'waecYears'));
    }

    private function teacherDashboard()
    {
        $myResources = Resource::where('uploaded_by', auth()->id())
            ->latest()
            ->get();

        return view('dashboard.teacher', compact('myResources'));
    }

    private function adminDashboard()
    {
        $totalUsers = \App\Models\User::count();
        $totalResources = Resource::count();
        $totalQuestions = WaecQuestion::count();

        return view('dashboard.admin', compact('totalUsers', 'totalResources', 'totalQuestions'));
    }
}

