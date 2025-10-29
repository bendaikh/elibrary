<?php

namespace App\Http\Controllers;

use App\Models\Resource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class UploadController extends Controller
{
    public function __construct()
    {
        $this->middleware('role:teacher,admin');
    }

    public function index()
    {
        $user = auth()->user();
        
        if ($user->isTeacher()) {
            return $this->teacherUpload();
        } else {
            return $this->adminUpload();
        }
    }

    private function teacherUpload()
    {
        $myResources = Resource::where('uploaded_by', auth()->id())
            ->latest()
            ->paginate(10);

        $subjects = Resource::distinct()->pluck('subject')->sort()->values();
        $classLevels = Resource::distinct()->pluck('class_level')->sort()->values();
        $resourceTypes = Resource::distinct()->pluck('type')->sort()->values();

        return view('upload.teacher', compact('myResources', 'subjects', 'classLevels', 'resourceTypes'));
    }

    private function adminUpload()
    {
        $allResources = Resource::with('uploader')
            ->latest()
            ->paginate(15);

        $myResources = Resource::where('uploaded_by', auth()->id())
            ->latest()
            ->paginate(10);

        $subjects = Resource::distinct()->pluck('subject')->sort()->values();
        $classLevels = Resource::distinct()->pluck('class_level')->sort()->values();
        $resourceTypes = Resource::distinct()->pluck('type')->sort()->values();

        return view('upload.admin', compact('allResources', 'myResources', 'subjects', 'classLevels', 'resourceTypes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string|max:1000',
            'subject' => 'required|string|max:100',
            'class_level' => 'required|string|max:50',
            'type' => 'required|string|in:textbook,journal,video,past_question,teacher_note,other',
            'file' => 'required|file|mimes:pdf,doc,docx,ppt,pptx,txt,jpg,jpeg,png,mp4,avi,mov|max:10240', // 10MB max
            'is_published' => 'boolean'
        ]);

        $file = $request->file('file');
        $filename = time() . '_' . $file->getClientOriginalName();
        $path = $file->storeAs('resources', $filename, 'public');

        $resource = Resource::create([
            'title' => $request->title,
            'description' => $request->description,
            'subject' => $request->subject,
            'class_level' => $request->class_level,
            'type' => $request->type,
            'file_path' => $path,
            'file_size' => $file->getSize(),
            'file_type' => $file->getMimeType(),
            'is_published' => $request->boolean('is_published', false),
            'uploaded_by' => auth()->id()
        ]);

        return response()->json([
            'message' => 'Resource uploaded successfully!',
            'resource' => $resource
        ]);
    }

    public function update(Request $request, $id)
    {
        $resource = Resource::findOrFail($id);
        
        // Check if user can edit this resource
        if (auth()->user()->isTeacher() && $resource->uploaded_by !== auth()->id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string|max:1000',
            'subject' => 'required|string|max:100',
            'class_level' => 'required|string|max:50',
            'type' => 'required|string|in:textbook,journal,video,past_question,teacher_note,other',
            'is_published' => 'boolean'
        ]);

        $resource->update([
            'title' => $request->title,
            'description' => $request->description,
            'subject' => $request->subject,
            'class_level' => $request->class_level,
            'type' => $request->type,
            'is_published' => $request->boolean('is_published', $resource->is_published)
        ]);

        return response()->json([
            'message' => 'Resource updated successfully!',
            'resource' => $resource
        ]);
    }

    public function destroy($id)
    {
        $resource = Resource::findOrFail($id);
        
        // Check if user can delete this resource
        if (auth()->user()->isTeacher() && $resource->uploaded_by !== auth()->id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        // Delete file from storage
        if (Storage::disk('public')->exists($resource->file_path)) {
            Storage::disk('public')->delete($resource->file_path);
        }

        $resource->delete();

        return response()->json(['message' => 'Resource deleted successfully!']);
    }

    public function togglePublish($id)
    {
        $resource = Resource::findOrFail($id);
        
        // Only admins can toggle publish status
        if (!auth()->user()->isAdmin()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $resource->update(['is_published' => !$resource->is_published]);

        return response()->json([
            'message' => $resource->is_published ? 'Resource published!' : 'Resource unpublished!',
            'resource' => $resource
        ]);
    }
}
