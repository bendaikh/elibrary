<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Resource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ResourceController extends Controller
{
    public function index(Request $request)
    {
        $query = Resource::where('is_published', true);

        if ($request->has('subject')) {
            $query->where('subject', $request->subject);
        }

        if ($request->has('class_level')) {
            $query->where('class_level', $request->class_level);
        }

        if ($request->has('type')) {
            $query->where('type', $request->type);
        }

        return response()->json($query->with('uploader')->get());
    }

    public function show($id)
    {
        $resource = Resource::where('is_published', true)->findOrFail($id);
        return response()->json($resource->load('uploader'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'subject' => 'required|string',
            'type' => 'required|in:textbook,journal,video,past_question,teacher_notes',
            'file' => 'nullable|file|mimes:pdf,doc,docx,mp4,avi|max:10240',
        ]);

        $data = $request->only(['title', 'subject', 'class_level', 'type', 'description']);
        $data['uploaded_by'] = auth()->id();

        if ($request->hasFile('file')) {
            $data['file_url'] = $request->file('file')->store('resources', 'public');
        }

        $resource = Resource::create($data);

        return response()->json($resource, 201);
    }

    public function update(Request $request, $id)
    {
        $resource = Resource::findOrFail($id);
        
        if ($resource->uploaded_by !== auth()->id() && !auth()->user()->isAdmin()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $resource->update($request->only(['title', 'subject', 'class_level', 'type', 'description', 'is_published']));

        return response()->json($resource);
    }

    public function destroy($id)
    {
        $resource = Resource::findOrFail($id);
        
        if ($resource->uploaded_by !== auth()->id() && !auth()->user()->isAdmin()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        if ($resource->file_url) {
            Storage::disk('public')->delete($resource->file_url);
        }

        $resource->delete();

        return response()->json(['message' => 'Resource deleted']);
    }
}

