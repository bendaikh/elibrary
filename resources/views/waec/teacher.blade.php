@extends('layouts.app')

@section('content')
<div class="space-y-8">
    <!-- Header -->
    <div class="bg-gradient-to-r from-green-600 to-blue-600 rounded-2xl p-8 text-white">
        <h1 class="text-3xl font-bold mb-2">📝 WAEC Practice Management</h1>
        <p class="text-green-100">Monitor student performance and manage practice questions</p>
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
                    <span class="text-2xl">📚</span>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Subjects</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $subjects->count() }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Subject Performance Chart -->
    <div class="bg-white rounded-xl shadow-lg p-6">
        <h2 class="text-2xl font-bold text-gray-900 mb-6">Performance by Subject</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($subjects as $subject)
            <div class="bg-gray-50 rounded-lg p-4">
                <h3 class="font-semibold text-gray-900 mb-2">{{ $subject }}</h3>
                <div class="text-sm text-gray-600">
                    <div class="flex justify-between">
                        <span>Questions:</span>
                        <span>{{ $questions->where('subject', $subject)->count() }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Attempts:</span>
                        <span>{{ $questions->where('subject', $subject)->sum('attempts_count') }}</span>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <!-- Questions Management -->
    <div class="bg-white rounded-xl shadow-lg p-6">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-bold text-gray-900">Practice Questions</h2>
            <div class="flex space-x-3">
                <button onclick="addQuestion()" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition-colors">
                    ➕ Add Question
                </button>
                <button onclick="exportQuestions()" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors">
                    📤 Export
                </button>
            </div>
        </div>
        
        <!-- Filters -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Subject</label>
                <select id="subjectFilter" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent">
                    <option value="">All Subjects</option>
                    @foreach($subjects as $subject)
                        <option value="{{ $subject }}">{{ $subject }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Year</label>
                <select id="yearFilter" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent">
                    <option value="">All Years</option>
                    @foreach($years as $year)
                        <option value="{{ $year }}">{{ $year }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Search</label>
                <input type="text" id="searchInput" placeholder="Search questions..." 
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent">
            </div>
        </div>
        
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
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
                        <td class="px-6 py-4">
                            <div class="text-sm font-medium text-gray-900">{{ Str::limit($question->question, 80) }}</div>
                            <div class="text-sm text-gray-500">Correct: {{ $question->correct_answer }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $question->subject }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $question->year }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $question->attempts->count() }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            @if($question->attempts->count() > 0)
                                {{ number_format(($question->attempts->where('is_correct', true)->count() / $question->attempts->count()) * 100, 1) }}%
                            @else
                                N/A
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

    <!-- Recent Activity -->
    <div class="bg-white rounded-xl shadow-lg p-6">
        <h2 class="text-2xl font-bold text-gray-900 mb-6">Recent Student Activity</h2>
        
        <div class="space-y-4">
            @for($i = 0; $i < 5; $i++)
            <div class="bg-gray-50 rounded-lg p-4 flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center">
                        <span class="text-lg">👤</span>
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-900">Student Name</h3>
                        <p class="text-sm text-gray-600">Completed Mathematics practice - 8/10 correct</p>
                    </div>
                </div>
                <div class="text-sm text-gray-500">2 hours ago</div>
            </div>
            @endfor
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

function exportQuestions() {
    // Implementation for exporting questions
    console.log('Export questions');
}
</script>
@endsection
