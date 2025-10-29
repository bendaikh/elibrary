@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="mb-8">
        <h1 class="text-4xl font-bold text-gray-900 mb-2">Teacher Dashboard</h1>
        <p class="text-gray-600">Manage your teaching resources and track student progress</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="card p-6 bg-gradient-to-br from-green-500 to-green-600 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-green-100 text-sm">My Resources</p>
                    <p class="text-3xl font-bold">{{ $myResources->count() }}</p>
                </div>
                <span class="text-5xl">📚</span>
            </div>
        </div>
        
        <div class="card p-6 bg-gradient-to-br from-blue-500 to-blue-600 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-blue-100 text-sm">Published</p>
                    <p class="text-3xl font-bold">{{ $myResources->where('is_published', true)->count() }}</p>
                </div>
                <span class="text-5xl">✅</span>
            </div>
        </div>
        
        <div class="card p-6 bg-gradient-to-br from-purple-500 to-purple-600 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-purple-100 text-sm">Students</p>
                    <p class="text-3xl font-bold">-</p>
                </div>
                <span class="text-5xl">👥</span>
            </div>
        </div>
    </div>

    <div class="card p-6 mb-8">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-2xl font-bold text-gray-900">Upload New Resource</h2>
            <button onclick="document.getElementById('upload-form').classList.toggle('hidden')" class="btn-primary">
                + Upload Resource
            </button>
        </div>
        
        <form id="upload-form" class="hidden space-y-4" method="POST" action="/api/resources" enctype="multipart/form-data">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Title</label>
                    <input type="text" name="title" required class="input-field">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Subject</label>
                    <input type="text" name="subject" required class="input-field">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Type</label>
                    <select name="type" required class="input-field">
                        <option value="textbook">Textbook</option>
                        <option value="journal">Journal</option>
                        <option value="video">Video</option>
                        <option value="past_question">Past Question</option>
                        <option value="teacher_notes">Teacher Notes</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Class Level</label>
                    <input type="text" name="class_level" class="input-field" placeholder="e.g., 9th Grade">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                    <textarea name="description" rows="3" class="input-field"></textarea>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-2">File</label>
                    <input type="file" name="file" class="input-field">
                </div>
            </div>
            <button type="submit" class="btn-primary">Upload Resource</button>
        </form>
    </div>

    <div class="mb-8">
        <h2 class="text-2xl font-bold text-gray-900 mb-6">My Resources</h2>
        <div id="app-resources">
            <resource-grid :resources="{{ json_encode($myResources) }}"></resource-grid>
        </div>
    </div>
</div>

@endsection

