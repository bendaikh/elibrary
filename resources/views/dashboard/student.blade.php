@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="mb-8">
        <h1 class="text-4xl font-bold bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent mb-2">Welcome to Your Digital Library</h1>
        <p class="text-gray-600 text-lg">Explore resources, practice WAEC questions, and get AI-powered study assistance</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        <!-- Quick Stats -->
        <div class="card p-6 bg-gradient-to-br from-blue-500 to-blue-600 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-blue-100 text-sm">Total Resources</p>
                    <p class="text-3xl font-bold">{{ $recentResources->count() }}+</p>
                </div>
                <span class="text-5xl">📚</span>
            </div>
        </div>
        
        <div class="card p-6 bg-gradient-to-br from-purple-500 to-purple-600 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-purple-100 text-sm">Subjects Available</p>
                    <p class="text-3xl font-bold">{{ count($subjects) }}</p>
                </div>
                <span class="text-5xl">📖</span>
            </div>
        </div>
        
        <div class="card p-6 bg-gradient-to-br from-pink-500 to-pink-600 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-pink-100 text-sm">WAEC Questions</p>
                    <p class="text-3xl font-bold">{{ count($waecYears) }} Years</p>
                </div>
                <span class="text-5xl">📝</span>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <!-- AI Assistant -->
        <div id="ai-assistant-app">
            <ai-assistant></ai-assistant>
        </div>
        
        <!-- WAEC Practice -->
        <div id="waec-app">
            <waec-practice 
                :subjects="{{ json_encode($waecSubjects->toArray()) }}" 
                :years="{{ json_encode($waecYears->toArray()) }}"
            ></waec-practice>
        </div>
    </div>

    <!-- Library Shelves -->
    <div class="mb-8">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-bold text-gray-900">Digital Bookshelves</h2>
            <div class="flex gap-2">
                <select id="filter-subject" class="input-field text-sm">
                    <option value="">All Subjects</option>
                    @foreach($subjects as $subject)
                        <option value="{{ $subject }}">{{ $subject }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        
        <div id="app-resources">
            <resource-grid :resources="{{ json_encode($recentResources) }}"></resource-grid>
        </div>
    </div>

    <!-- Subject Shelves -->
    <div class="mb-8">
        <h2 class="text-2xl font-bold text-gray-900 mb-6">Browse by Subject</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4">
            @foreach($subjects as $subject)
                <a href="#" class="card p-6 text-center hover:shadow-xl transform hover:scale-105 transition">
                    <div class="text-4xl mb-2">📚</div>
                    <h3 class="font-semibold text-gray-800">{{ $subject }}</h3>
                </a>
            @endforeach
        </div>
    </div>
</div>

@endsection

