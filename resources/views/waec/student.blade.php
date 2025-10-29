@extends('layouts.app')

@section('content')
<div class="space-y-8">
    <!-- Header -->
    <div class="bg-gradient-to-r from-orange-600 to-red-600 rounded-2xl p-8 text-white">
        <h1 class="text-3xl font-bold mb-2">📝 WAEC Practice</h1>
        <p class="text-orange-100">Practice with past WAEC questions and track your progress</p>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white rounded-xl shadow-lg p-6">
            <div class="flex items-center">
                <div class="p-3 bg-blue-100 rounded-lg">
                    <span class="text-2xl">📊</span>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Total Attempts</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $totalAttempts }}</p>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-xl shadow-lg p-6">
            <div class="flex items-center">
                <div class="p-3 bg-green-100 rounded-lg">
                    <span class="text-2xl">🎯</span>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Accuracy Rate</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $accuracy }}%</p>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-xl shadow-lg p-6">
            <div class="flex items-center">
                <div class="p-3 bg-purple-100 rounded-lg">
                    <span class="text-2xl">📚</span>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Subjects Available</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $subjects->count() }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Practice Setup -->
    <div class="bg-white rounded-xl shadow-lg p-6">
        <h2 class="text-2xl font-bold text-gray-900 mb-6">Start New Practice Session</h2>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Subject</label>
                <select id="practiceSubject" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent">
                    <option value="">Select Subject</option>
                    @foreach($subjects as $subject)
                        <option value="{{ $subject }}">{{ $subject }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Year</label>
                <select id="practiceYear" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent">
                    <option value="">Any Year</option>
                    @foreach($years as $year)
                        <option value="{{ $year }}">{{ $year }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Number of Questions</label>
                <select id="questionCount" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent">
                    <option value="5">5 Questions</option>
                    <option value="10" selected>10 Questions</option>
                    <option value="20">20 Questions</option>
                    <option value="30">30 Questions</option>
                </select>
            </div>
        </div>
        
        <div class="mt-6">
            <button onclick="startPractice()" class="bg-orange-600 text-white px-8 py-3 rounded-lg hover:bg-orange-700 transition-colors text-lg font-semibold">
                🚀 Start Practice Session
            </button>
        </div>
    </div>

    <!-- Recent Attempts -->
    @if($recentAttempts->count() > 0)
    <div class="bg-white rounded-xl shadow-lg p-6">
        <h2 class="text-2xl font-bold text-gray-900 mb-6">Recent Practice Sessions</h2>
        
        <div class="space-y-4">
            @foreach($recentAttempts as $attempt)
            <div class="bg-gray-50 rounded-lg p-4 flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <div class="w-12 h-12 bg-orange-100 rounded-lg flex items-center justify-center">
                        <span class="text-2xl">📝</span>
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-900">{{ $attempt->question->subject }}</h3>
                        <p class="text-sm text-gray-600">{{ $attempt->question->year }} • {{ $attempt->created_at->format('M d, Y H:i') }}</p>
                    </div>
                </div>
                <div class="flex items-center space-x-4">
                    <div class="text-center">
                        <div class="text-lg font-bold {{ $attempt->is_correct ? 'text-green-600' : 'text-red-600' }}">
                            {{ $attempt->is_correct ? '✓' : '✗' }}
                        </div>
                        <div class="text-xs text-gray-500">Score</div>
                    </div>
                    <div class="text-center">
                        <div class="text-lg font-bold text-gray-900">{{ $attempt->score }}</div>
                        <div class="text-xs text-gray-500">Points</div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    <!-- Practice Modal -->
    <div id="practiceModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="bg-white rounded-xl max-w-4xl w-full max-h-[90vh] overflow-y-auto">
                <div class="p-6">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-2xl font-bold text-gray-900">Practice Session</h3>
                        <button onclick="closePractice()" class="text-gray-400 hover:text-gray-600">
                            <span class="text-2xl">×</span>
                        </button>
                    </div>
                    
                    <div id="practiceContent">
                        <!-- Practice content will be loaded here -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
let currentQuestions = [];
let currentQuestionIndex = 0;
let userAnswers = {};
let startTime = null;

function startPractice() {
    const subject = document.getElementById('practiceSubject').value;
    const year = document.getElementById('practiceYear').value;
    const count = document.getElementById('questionCount').value;
    
    if (!subject) {
        alert('Please select a subject');
        return;
    }
    
    const data = {
        subject: subject,
        year: year || null,
        count: parseInt(count)
    };
    
    fetch('/waec/practice', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify(data)
    })
    .then(response => response.json())
    .then(data => {
        currentQuestions = data;
        currentQuestionIndex = 0;
        userAnswers = {};
        startTime = Date.now();
        showQuestion();
        document.getElementById('practiceModal').classList.remove('hidden');
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Failed to load practice questions');
    });
}

function showQuestion() {
    if (currentQuestionIndex >= currentQuestions.length) {
        finishPractice();
        return;
    }
    
    const question = currentQuestions[currentQuestionIndex];
    const content = document.getElementById('practiceContent');
    
    content.innerHTML = `
        <div class="mb-6">
            <div class="flex items-center justify-between mb-4">
                <span class="text-sm text-gray-600">Question ${currentQuestionIndex + 1} of ${currentQuestions.length}</span>
                <span class="text-sm text-gray-600">${question.subject} - ${question.year}</span>
            </div>
            
            <div class="bg-gray-50 rounded-lg p-6 mb-6">
                <h4 class="text-lg font-semibold text-gray-900 mb-4">${question.question}</h4>
                
                <div class="space-y-3">
                    <label class="flex items-center p-3 border rounded-lg hover:bg-blue-50 cursor-pointer">
                        <input type="radio" name="answer" value="A" class="mr-3">
                        <span class="font-medium mr-2">A.</span>
                        <span>${question.option_a}</span>
                    </label>
                    <label class="flex items-center p-3 border rounded-lg hover:bg-blue-50 cursor-pointer">
                        <input type="radio" name="answer" value="B" class="mr-3">
                        <span class="font-medium mr-2">B.</span>
                        <span>${question.option_b}</span>
                    </label>
                    <label class="flex items-center p-3 border rounded-lg hover:bg-blue-50 cursor-pointer">
                        <input type="radio" name="answer" value="C" class="mr-3">
                        <span class="font-medium mr-2">C.</span>
                        <span>${question.option_c}</span>
                    </label>
                    <label class="flex items-center p-3 border rounded-lg hover:bg-blue-50 cursor-pointer">
                        <input type="radio" name="B" value="D" class="mr-3">
                        <span class="font-medium mr-2">D.</span>
                        <span>${question.option_d}</span>
                    </label>
                </div>
            </div>
            
            <div class="flex justify-between">
                <button onclick="previousQuestion()" ${currentQuestionIndex === 0 ? 'disabled' : ''} 
                        class="px-6 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 disabled:opacity-50">
                    ← Previous
                </button>
                <button onclick="nextQuestion()" 
                        class="px-6 py-2 bg-orange-600 text-white rounded-lg hover:bg-orange-700">
                    ${currentQuestionIndex === currentQuestions.length - 1 ? 'Finish' : 'Next →'}
                </button>
            </div>
        </div>
    `;
}

function nextQuestion() {
    const selectedAnswer = document.querySelector('input[name="answer"]:checked');
    if (selectedAnswer) {
        userAnswers[currentQuestions[currentQuestionIndex].id] = selectedAnswer.value;
    }
    
    currentQuestionIndex++;
    showQuestion();
}

function previousQuestion() {
    if (currentQuestionIndex > 0) {
        currentQuestionIndex--;
        showQuestion();
    }
}

function finishPractice() {
    const timeTaken = Math.floor((Date.now() - startTime) / 1000);
    
    // Submit all answers
    const promises = Object.entries(userAnswers).map(([questionId, answer]) => {
        return fetch('/waec/submit-attempt', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                question_id: questionId,
                selected_answer: answer,
                time_taken: timeTaken
            })
        });
    });
    
    Promise.all(promises).then(() => {
        const content = document.getElementById('practiceContent');
        content.innerHTML = `
            <div class="text-center py-12">
                <div class="text-6xl mb-4">🎉</div>
                <h3 class="text-2xl font-bold text-gray-900 mb-4">Practice Session Complete!</h3>
                <p class="text-gray-600 mb-6">You answered ${currentQuestions.length} questions in ${Math.floor(timeTaken / 60)} minutes and ${timeTaken % 60} seconds.</p>
                <div class="flex justify-center space-x-4">
                    <button onclick="closePractice()" class="px-6 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700">
                        Close
                    </button>
                    <button onclick="startPractice()" class="px-6 py-2 bg-orange-600 text-white rounded-lg hover:bg-orange-700">
                        Practice Again
                    </button>
                </div>
            </div>
        `;
    });
}

function closePractice() {
    document.getElementById('practiceModal').classList.add('hidden');
    location.reload(); // Refresh to show updated stats
}
</script>
@endsection
