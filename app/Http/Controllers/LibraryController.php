<?php

namespace App\Http\Controllers;

use App\Models\Resource;
use Illuminate\Http\Request;

class LibraryController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        if ($user->isStudent()) {
            return $this->studentLibrary();
        } elseif ($user->isTeacher()) {
            return $this->teacherLibrary();
        } else {
            return $this->adminLibrary();
        }
    }

    private function studentLibrary()
    {
        $subjects = Resource::where('is_published', true)
            ->distinct()
            ->pluck('subject')
            ->sort()
            ->values();

        $resources = Resource::where('is_published', true)
            ->with('uploader')
            ->latest()
            ->paginate(12);

        $classLevels = Resource::where('is_published', true)
            ->distinct()
            ->pluck('class_level')
            ->sort()
            ->values();

        $resourceTypes = Resource::where('is_published', true)
            ->distinct()
            ->pluck('type')
            ->sort()
            ->values();

        return view('library.student', compact('subjects', 'resources', 'classLevels', 'resourceTypes'));
    }

    private function teacherLibrary()
    {
        $myResources = Resource::where('uploaded_by', auth()->id())
            ->latest()
            ->paginate(10);

        $allResources = Resource::with('uploader')
            ->latest()
            ->paginate(12);

        $subjects = Resource::distinct()->pluck('subject')->sort()->values();
        $classLevels = Resource::distinct()->pluck('class_level')->sort()->values();
        $resourceTypes = Resource::distinct()->pluck('type')->sort()->values();

        return view('library.teacher', compact('myResources', 'allResources', 'subjects', 'classLevels', 'resourceTypes'));
    }

    private function adminLibrary()
    {
        $resources = Resource::with('uploader')
            ->latest()
            ->paginate(15);

        $totalResources = Resource::count();
        $publishedResources = Resource::where('is_published', true)->count();
        $unpublishedResources = Resource::where('is_published', false)->count();

        $subjects = Resource::distinct()->pluck('subject')->sort()->values();
        $classLevels = Resource::distinct()->pluck('class_level')->sort()->values();
        $resourceTypes = Resource::distinct()->pluck('type')->sort()->values();

        return view('library.admin', compact('resources', 'totalResources', 'publishedResources', 'unpublishedResources', 'subjects', 'classLevels', 'resourceTypes'));
    }

    public function filter(Request $request)
    {
        $query = Resource::query();

        if (auth()->user()->isStudent()) {
            $query->where('is_published', true);
        }

        if ($request->filled('subject')) {
            $query->where('subject', $request->subject);
        }

        if ($request->filled('class_level')) {
            $query->where('class_level', $request->class_level);
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%');
            });
        }

        $resources = $query->with('uploader')->latest()->paginate(12);

        return response()->json($resources);
    }
}
