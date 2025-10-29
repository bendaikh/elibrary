@extends('layouts.app')

@section('content')
<div class="space-y-8">
    <!-- Header -->
    <div class="bg-gradient-to-r from-green-600 to-blue-600 rounded-2xl p-8 text-white">
        <h1 class="text-3xl font-bold mb-2">🤖 AI Assistant Management</h1>
        <p class="text-green-100">Monitor AI interactions and help students with their studies</p>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white rounded-xl shadow-lg p-6">
            <div class="flex items-center">
                <div class="p-3 bg-purple-100 rounded-lg">
                    <span class="text-2xl">💬</span>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">My Queries</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $totalQueries }}</p>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-xl shadow-lg p-6">
            <div class="flex items-center">
                <div class="p-3 bg-blue-100 rounded-lg">
                    <span class="text-2xl">👥</span>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">All Queries</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $allQueries->total() }}</p>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-xl shadow-lg p-6">
            <div class="flex items-center">
                <div class="p-3 bg-green-100 rounded-lg">
                    <span class="text-2xl">⚡</span>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Avg Response</p>
                    <p class="text-2xl font-bold text-gray-900">1.2s</p>
                </div>
            </div>
        </div>
    </div>

    <!-- AI Chat Interface -->
    <div class="bg-white rounded-xl shadow-lg p-6">
        <h2 class="text-2xl font-bold text-gray-900 mb-6">AI Assistant</h2>
        
        <div id="chatContainer" class="h-96 overflow-y-auto border border-gray-200 rounded-lg p-4 mb-4 bg-gray-50">
            <div class="space-y-4" id="chatMessages">
                <!-- Welcome message -->
                <div class="flex items-start space-x-3">
                    <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center">
                        <span class="text-lg">🤖</span>
                    </div>
                    <div class="bg-white rounded-lg p-3 shadow-sm max-w-2xl">
                        <p class="text-gray-800">Hello! I'm your AI teaching assistant. I can help you with:</p>
                        <ul class="mt-2 text-sm text-gray-600 list-disc list-inside">
                            <li>Creating lesson plans and activities</li>
                            <li>Explaining complex concepts simply</li>
                            <li>Generating quiz questions and answers</li>
                            <li>Providing teaching strategies</li>
                            <li>Answering subject-specific questions</li>
                        </ul>
                        <p class="mt-2 text-sm text-gray-600">How can I assist you today?</p>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="flex space-x-3">
            <input type="text" id="questionInput" placeholder="Ask me anything about teaching or your subjects..." 
                   class="flex-1 px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent">
            <button onclick="askQuestion()" id="askButton" 
                    class="bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-700 transition-colors">
                Send
            </button>
        </div>
    </div>

    <!-- Teaching Quick Actions -->
    <div class="bg-white rounded-xl shadow-lg p-6">
        <h2 class="text-2xl font-bold text-gray-900 mb-6">Teaching Quick Actions</h2>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            <button onclick="askQuickQuestion('Create a lesson plan for quadratic equations')" 
                    class="p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors text-left">
                <div class="font-semibold text-gray-900 mb-1">📝 Lesson Planning</div>
                <div class="text-sm text-gray-600">Create a lesson plan for quadratic equations</div>
            </button>
            
            <button onclick="askQuickQuestion('Generate 5 quiz questions about photosynthesis')" 
                    class="p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors text-left">
                <div class="font-semibold text-gray-900 mb-1">❓ Quiz Generation</div>
                <div class="text-sm text-gray-600">Generate 5 quiz questions about photosynthesis</div>
            </button>
            
            <button onclick="askQuickQuestion('Explain Newton\'s laws in simple terms')" 
                    class="p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors text-left">
                <div class="font-semibold text-gray-900 mb-1">🔬 Science Teaching</div>
                <div class="text-sm text-gray-600">Explain Newton's laws in simple terms</div>
            </button>
            
            <button onclick="askQuickQuestion('What are effective classroom management strategies?')" 
                    class="p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors text-left">
                <div class="font-semibold text-gray-900 mb-1">👨‍🏫 Classroom Management</div>
                <div class="text-sm text-gray-600">What are effective classroom management strategies?</div>
            </button>
            
            <button onclick="askQuickQuestion('How to make literature engaging for students?')" 
                    class="p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors text-left">
                <div class="font-semibold text-gray-900 mb-1">📚 Literature Teaching</div>
                <div class="text-sm text-gray-600">How to make literature engaging for students?</div>
            </button>
            
            <button onclick="askQuickQuestion('Create a group activity for history class')" 
                    class="p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors text-left">
                <div class="font-semibold text-gray-900 mb-1">👥 Group Activities</div>
                <div class="text-sm text-gray-600">Create a group activity for history class</div>
            </button>
        </div>
    </div>

    <!-- All Queries Table -->
    <div class="bg-white rounded-xl shadow-lg p-6">
        <h2 class="text-2xl font-bold text-gray-900 mb-6">All AI Queries</h2>
        
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">User</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Question</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Response Time</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($allQueries as $query)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
                                    <span class="text-sm font-medium text-blue-800">{{ substr($query->user->name, 0, 1) }}</span>
                                </div>
                                <div class="ml-3">
                                    <div class="text-sm font-medium text-gray-900">{{ $query->user->name }}</div>
                                    <div class="text-sm text-gray-500">{{ ucfirst($query->user->role) }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-sm text-gray-900">{{ Str::limit($query->question, 60) }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $query->response_time ? $query->response_time . 'ms' : 'N/A' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $query->created_at->format('M d, H:i') }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <button onclick="viewQuery({{ $query->id }})" 
                                    class="text-blue-600 hover:text-blue-900">View</button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        @if($allQueries->hasPages())
        <div class="mt-6">
            {{ $allQueries->links() }}
        </div>
        @endif
    </div>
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
            <div class="bg-green-600 text-white rounded-lg p-3 max-w-2xl">
                <p>${message}</p>
            </div>
            <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center">
                <span class="text-lg">👤</span>
            </div>
        `;
    } else {
        messageDiv.className = 'flex items-start space-x-3';
        messageDiv.innerHTML = `
            <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center">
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

function viewQuery(id) {
    // Implementation for viewing query details
    console.log('View query:', id);
}

// Allow Enter key to send message
document.getElementById('questionInput').addEventListener('keypress', function(e) {
    if (e.key === 'Enter') {
        askQuestion();
    }
});
</script>
@endsection
