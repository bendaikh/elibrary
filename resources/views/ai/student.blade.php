@extends('layouts.app')

@section('content')
<div class="space-y-8">
    <!-- Header -->
    <div class="bg-gradient-to-r from-purple-600 to-pink-600 rounded-2xl p-8 text-white">
        <h1 class="text-3xl font-bold mb-2">🤖 AI Study Assistant</h1>
        <p class="text-purple-100">Get instant help with your studies and homework questions</p>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white rounded-xl shadow-lg p-6">
            <div class="flex items-center">
                <div class="p-3 bg-purple-100 rounded-lg">
                    <span class="text-2xl">💬</span>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Total Queries</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $totalQueries }}</p>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-xl shadow-lg p-6">
            <div class="flex items-center">
                <div class="p-3 bg-pink-100 rounded-lg">
                    <span class="text-2xl">⚡</span>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Avg Response Time</p>
                    <p class="text-2xl font-bold text-gray-900">1.2s</p>
                </div>
            </div>
        </div>
    </div>

    <!-- AI Chat Interface -->
    <div class="bg-white rounded-xl shadow-lg p-6">
        <h2 class="text-2xl font-bold text-gray-900 mb-6">Ask Your Question</h2>
        
        <div id="chatContainer" class="h-96 overflow-y-auto border border-gray-200 rounded-lg p-4 mb-4 bg-gray-50">
            <div class="space-y-4" id="chatMessages">
                <!-- Welcome message -->
                <div class="flex items-start space-x-3">
                    <div class="w-8 h-8 bg-purple-100 rounded-full flex items-center justify-center">
                        <span class="text-lg">🤖</span>
                    </div>
                    <div class="bg-white rounded-lg p-3 shadow-sm max-w-2xl">
                        <p class="text-gray-800">Hello! I'm your AI study assistant. I can help you with:</p>
                        <ul class="mt-2 text-sm text-gray-600 list-disc list-inside">
                            <li>Mathematics problems and explanations</li>
                            <li>English grammar and literature</li>
                            <li>Science concepts (Physics, Chemistry, Biology)</li>
                            <li>WAEC exam preparation</li>
                            <li>Study tips and strategies</li>
                        </ul>
                        <p class="mt-2 text-sm text-gray-600">What would you like to know?</p>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="flex space-x-3">
            <input type="text" id="questionInput" placeholder="Ask me anything about your studies..." 
                   class="flex-1 px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
            <button onclick="askQuestion()" id="askButton" 
                    class="bg-purple-600 text-white px-6 py-3 rounded-lg hover:bg-purple-700 transition-colors">
                Send
            </button>
        </div>
    </div>

    <!-- Quick Questions -->
    <div class="bg-white rounded-xl shadow-lg p-6">
        <h2 class="text-2xl font-bold text-gray-900 mb-6">Quick Questions</h2>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            <button onclick="askQuickQuestion('Explain quadratic equations')" 
                    class="p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors text-left">
                <div class="font-semibold text-gray-900 mb-1">Math Help</div>
                <div class="text-sm text-gray-600">Explain quadratic equations</div>
            </button>
            
            <button onclick="askQuickQuestion('What are the parts of speech?')" 
                    class="p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors text-left">
                <div class="font-semibold text-gray-900 mb-1">English Grammar</div>
                <div class="text-sm text-gray-600">What are the parts of speech?</div>
            </button>
            
            <button onclick="askQuickQuestion('Explain photosynthesis process')" 
                    class="p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors text-left">
                <div class="font-semibold text-gray-900 mb-1">Science</div>
                <div class="text-sm text-gray-600">Explain photosynthesis process</div>
            </button>
            
            <button onclick="askQuickQuestion('How to prepare for WAEC Mathematics?')" 
                    class="p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors text-left">
                <div class="font-semibold text-gray-900 mb-1">WAEC Prep</div>
                <div class="text-sm text-gray-600">How to prepare for WAEC Mathematics?</div>
            </button>
            
            <button onclick="askQuickQuestion('What are effective study techniques?')" 
                    class="p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors text-left">
                <div class="font-semibold text-gray-900 mb-1">Study Tips</div>
                <div class="text-sm text-gray-600">What are effective study techniques?</div>
            </button>
            
            <button onclick="askQuickQuestion('Explain the periodic table')" 
                    class="p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors text-left">
                <div class="font-semibold text-gray-900 mb-1">Chemistry</div>
                <div class="text-sm text-gray-600">Explain the periodic table</div>
            </button>
        </div>
    </div>

    <!-- Recent Queries -->
    @if($recentQueries->count() > 0)
    <div class="bg-white rounded-xl shadow-lg p-6">
        <h2 class="text-2xl font-bold text-gray-900 mb-6">Recent Questions</h2>
        
        <div class="space-y-4">
            @foreach($recentQueries as $query)
            <div class="bg-gray-50 rounded-lg p-4">
                <div class="flex items-start justify-between">
                    <div class="flex-1">
                        <h3 class="font-semibold text-gray-900 mb-1">{{ Str::limit($query->question, 80) }}</h3>
                        <p class="text-sm text-gray-600">{{ Str::limit($query->response, 120) }}</p>
                    </div>
                    <div class="text-xs text-gray-500 ml-4">
                        {{ $query->created_at->format('M d, H:i') }}
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif
</div>

<script>
function askQuestion() {
    const input = document.getElementById('questionInput');
    const question = input.value.trim();
    
    if (!question) return;
    
    // Add user message to chat
    addMessage(question, 'user');
    input.value = '';
    
    // Disable button and show loading
    const button = document.getElementById('askButton');
    button.disabled = true;
    button.textContent = 'Thinking...';
    
    // Send question to AI
    fetch('/ai-assistant/ask', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({ question: question })
    })
    .then(response => response.json())
    .then(data => {
        addMessage(data.response, 'ai');
    })
    .catch(error => {
        addMessage('Sorry, I encountered an error. Please try again.', 'ai');
        console.error('Error:', error);
    })
    .finally(() => {
        button.disabled = false;
        button.textContent = 'Send';
    });
}

function askQuickQuestion(question) {
    document.getElementById('questionInput').value = question;
    askQuestion();
}

function addMessage(message, sender) {
    const chatMessages = document.getElementById('chatMessages');
    const messageDiv = document.createElement('div');
    
    if (sender === 'user') {
        messageDiv.className = 'flex items-start space-x-3 justify-end';
        messageDiv.innerHTML = `
            <div class="bg-purple-600 text-white rounded-lg p-3 max-w-2xl">
                <p>${message}</p>
            </div>
            <div class="w-8 h-8 bg-purple-100 rounded-full flex items-center justify-center">
                <span class="text-lg">👤</span>
            </div>
        `;
    } else {
        messageDiv.className = 'flex items-start space-x-3';
        messageDiv.innerHTML = `
            <div class="w-8 h-8 bg-purple-100 rounded-full flex items-center justify-center">
                <span class="text-lg">🤖</span>
            </div>
            <div class="bg-white rounded-lg p-3 shadow-sm max-w-2xl">
                <p class="text-gray-800">${message}</p>
            </div>
        `;
    }
    
    chatMessages.appendChild(messageDiv);
    
    // Scroll to bottom
    const chatContainer = document.getElementById('chatContainer');
    chatContainer.scrollTop = chatContainer.scrollHeight;
}

// Allow Enter key to send message
document.getElementById('questionInput').addEventListener('keypress', function(e) {
    if (e.key === 'Enter') {
        askQuestion();
    }
});
</script>
@endsection
