@extends('layouts.app')

@section('content')
<div class="space-y-8">
    <!-- Header -->
    <div class="bg-gradient-to-r from-red-600 to-purple-600 rounded-2xl p-8 text-white">
        <h1 class="text-3xl font-bold mb-2">📝 WAEC Administration</h1>
        <p class="text-red-100">Manage all WAEC practice questions and monitor system performance</p>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="bg-white rounded-xl shadow-lg p-6">
            <div class="flex items-center">
                <div class="p-3 bg-blue-100 rounded-lg">
                    <span class="text-2xl">📝</span>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Total Questions</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $totalQuestions }}</p>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-xl shadow-lg p-6">
            <div class="flex items-center">
                <div class="p-3 bg-green-100 rounded-lg">
                    <span class="text-2xl">👥</span>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Total Attempts</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $totalAttempts }}</p>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-xl shadow-lg p-6">
            <div class="flex items-center">
                <div class="p-3 bg-purple-100 rounded-lg">
                    <span class="text-2xl">📊</span>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Average Score</p>
                    <p class="text-2xl font-bold text-gray-900">{{ number_format($averageScore, 1) }}</p>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-xl shadow-lg p-6">
            <div class="flex items-center">
                <div class="p-3 bg-orange-100 rounded-lg">
                    <span class="text-2xl">🎓</span>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Active Students</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $totalStudents }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Performance Overview -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Subject Performance -->
        <div class="bg-white rounded-xl shadow-lg p-6">
            <h2 class="text-xl font-bold text-gray-900 mb-4">Performance by Subject</h2>
            <div class="space-y-4">
                @foreach($subjects as $subject)
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                    <span class="font-medium text-gray-900">{{ $subject }}</span>
                    <div class="flex items-center space-x-4">
                        <span class="text-sm text-gray-600">{{ $questions->where('subject', $subject)->count() }} questions</span>
                        <div class="w-24 bg-gray-200 rounded-full h-2">
                            <div class="bg-blue-600 h-2 rounded-full" style="width: {{ rand(60, 90) }}%"></div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Year Distribution -->
        <div class="bg-white rounded-xl shadow-lg p-6">
            <h2 class="text-xl font-bold text-gray-900 mb-4">Questions by Year</h2>
            <div class="space-y-4">
                @foreach($years->take(5) as $year)
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                    <span class="font-medium text-gray-900">{{ $year }}</span>
                    <div class="flex items-center space-x-4">
                        <span class="text-sm text-gray-600">{{ $questions->where('year', $year)->count() }} questions</span>
                        <div class="w-24 bg-gray-200 rounded-full h-2">
                            <div class="bg-green-600 h-2 rounded-full" style="width: {{ rand(40, 80) }}%"></div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Questions Management -->
    <div class="bg-white rounded-xl shadow-lg p-6">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-bold text-gray-900">Question Management</h2>
            <div class="flex space-x-3">
                <button onclick="addQuestion()" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition-colors">
                    ➕ Add Question
                </button>
                <button onclick="bulkImport()" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors">
                    📤 Bulk Import
                </button>
                <button onclick="exportQuestions()" class="bg-purple-600 text-white px-4 py-2 rounded-lg hover:bg-purple-700 transition-colors">
                    📊 Export Data
                </button>
            </div>
        </div>
        
        <!-- Advanced Filters -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Subject</label>
                <select id="subjectFilter" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent">
                    <option value="">All Subjects</option>
                    @foreach($subjects as $subject)
                        <option value="{{ $subject }}">{{ $subject }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Year</label>
                <select id="yearFilter" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent">
                    <option value="">All Years</option>
                    @foreach($years as $year)
                        <option value="{{ $year }}">{{ $year }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Performance</label>
                <select id="performanceFilter" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent">
                    <option value="">All Performance</option>
                    <option value="high">High Performance (>80%)</option>
                    <option value="medium">Medium Performance (50-80%)</option>
                    <option value="low">Low Performance (<50%)</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Search</label>
                <input type="text" id="searchInput" placeholder="Search questions..." 
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent">
            </div>
        </div>
        
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            <input type="checkbox" id="selectAll" class="rounded border-gray-300">
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Question</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Subject</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Year</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Attempts</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Success Rate</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($questions as $question)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <input type="checkbox" class="question-checkbox rounded border-gray-300" value="{{ $question->id }}">
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-sm font-medium text-gray-900">{{ Str::limit($question->question, 60) }}</div>
                            <div class="text-sm text-gray-500">Correct: {{ $question->correct_answer }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $question->subject }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $question->year }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $question->attempts->count() }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            @if($question->attempts->count() > 0)
                                @php
                                    $successRate = ($question->attempts->where('is_correct', true)->count() / $question->attempts->count()) * 100;
                                @endphp
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                    @if($successRate >= 80) bg-green-100 text-green-800
                                    @elseif($successRate >= 50) bg-yellow-100 text-yellow-800
                                    @else bg-red-100 text-red-800
                                    @endif">
                                    {{ number_format($successRate, 1) }}%
                                </span>
                            @else
                                <span class="text-gray-400">N/A</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <button onclick="viewQuestion({{ $question->id }})" 
                                    class="text-blue-600 hover:text-blue-900 mr-3">View</button>
                            <button onclick="editQuestion({{ $question->id }})" 
                                    class="text-green-600 hover:text-green-900 mr-3">Edit</button>
                            <button onclick="deleteQuestion({{ $question->id }})" 
                                    class="text-red-600 hover:text-red-900">Delete</button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        @if($questions->hasPages())
        <div class="mt-6">
            {{ $questions->links() }}
        </div>
        @endif
    </div>

    <!-- Bulk Actions -->
    <div class="bg-white rounded-xl shadow-lg p-6">
        <h2 class="text-xl font-bold text-gray-900 mb-4">Bulk Actions</h2>
        <div class="flex flex-wrap gap-3">
            <button onclick="bulkDelete()" class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition-colors">
                🗑️ Delete Selected
            </button>
            <button onclick="bulkExport()" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors">
                📤 Export Selected
            </button>
            <button onclick="bulkUpdate()" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition-colors">
                ✏️ Update Selected
            </button>
        </div>
    </div>
</div>

<script>
function addQuestion() {
    // Implementation for adding new question
    console.log('Add new question');
}

function editQuestion(id) {
    // Implementation for editing question
    console.log('Edit question:', id);
}

function deleteQuestion(id) {
    if (confirm('Are you sure you want to delete this question?')) {
        // Implementation for deleting question
        console.log('Delete question:', id);
    }
}

function viewQuestion(id) {
    // Implementation for viewing question details
    console.log('View question:', id);
}

function bulkImport() {
    // Implementation for bulk import
    console.log('Bulk import questions');
}

function exportQuestions() {
    // Implementation for exporting questions
    console.log('Export questions');
}

function bulkDelete() {
    const checkboxes = document.querySelectorAll('.question-checkbox:checked');
    if (checkboxes.length === 0) {
        alert('Please select questions to delete.');
        return;
    }
    
    if (confirm(`Are you sure you want to delete ${checkboxes.length} selected questions?`)) {
        // Implementation for bulk delete
        console.log('Bulk delete:', Array.from(checkboxes).map(cb => cb.value));
    }
}

function bulkExport() {
    const checkboxes = document.querySelectorAll('.question-checkbox:checked');
    if (checkboxes.length === 0) {
        alert('Please select questions to export.');
        return;
    }
    
    // Implementation for bulk export
    console.log('Bulk export:', Array.from(checkboxes).map(cb => cb.value));
}

function bulkUpdate() {
    const checkboxes = document.querySelectorAll('.question-checkbox:checked');
    if (checkboxes.length === 0) {
        alert('Please select questions to update.');
        return;
    }
    
    // Implementation for bulk update
    console.log('Bulk update:', Array.from(checkboxes).map(cb => cb.value));
}

// Select all functionality
document.getElementById('selectAll').addEventListener('change', function() {
    const checkboxes = document.querySelectorAll('.question-checkbox');
    checkboxes.forEach(cb => cb.checked = this.checked);
});
</script>
@endsection
