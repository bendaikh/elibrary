@extends('layouts.app')

@section('content')
<div class="space-y-8">
    <!-- Header -->
    <div class="bg-gradient-to-r from-purple-600 to-pink-600 rounded-2xl p-8 text-white">
        <h1 class="text-3xl font-bold mb-2">📊 System Analytics</h1>
        <p class="text-purple-100">Comprehensive insights into system usage and performance</p>
    </div>

    <!-- Main Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-5 gap-6">
        <div class="bg-white rounded-xl shadow-lg p-6">
            <div class="flex items-center">
                <div class="p-3 bg-blue-100 rounded-lg">
                    <span class="text-2xl">👥</span>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Total Users</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $totalUsers }}</p>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-xl shadow-lg p-6">
            <div class="flex items-center">
                <div class="p-3 bg-green-100 rounded-lg">
                    <span class="text-2xl">📚</span>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Resources</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $totalResources }}</p>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-xl shadow-lg p-6">
            <div class="flex items-center">
                <div class="p-3 bg-orange-100 rounded-lg">
                    <span class="text-2xl">📝</span>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Questions</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $totalQuestions }}</p>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-xl shadow-lg p-6">
            <div class="flex items-center">
                <div class="p-3 bg-purple-100 rounded-lg">
                    <span class="text-2xl">🎯</span>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Attempts</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $totalAttempts }}</p>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-xl shadow-lg p-6">
            <div class="flex items-center">
                <div class="p-3 bg-pink-100 rounded-lg">
                    <span class="text-2xl">🤖</span>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">AI Queries</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $totalAiQueries }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- User Growth Chart -->
        <div class="bg-white rounded-xl shadow-lg p-6">
            <h2 class="text-xl font-bold text-gray-900 mb-4">User Growth (Last 12 Months)</h2>
            <div class="h-64 flex items-center justify-center">
                <div class="text-center">
                    <div class="text-4xl mb-2">📈</div>
                    <p class="text-gray-600">Chart visualization would go here</p>
                    <div class="mt-4 space-y-2">
                        @foreach($monthlyUsers as $month)
                        <div class="flex justify-between text-sm">
                            <span>{{ $month->month }}</span>
                            <span class="font-semibold">{{ $month->count }} users</span>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <!-- Resource Upload Chart -->
        <div class="bg-white rounded-xl shadow-lg p-6">
            <h2 class="text-xl font-bold text-gray-900 mb-4">Resource Uploads (Last 12 Months)</h2>
            <div class="h-64 flex items-center justify-center">
                <div class="text-center">
                    <div class="text-4xl mb-2">📊</div>
                    <p class="text-gray-600">Chart visualization would go here</p>
                    <div class="mt-4 space-y-2">
                        @foreach($monthlyResources as $month)
                        <div class="flex justify-between text-sm">
                            <span>{{ $month->month }}</span>
                            <span class="font-semibold">{{ $month->count }} resources</span>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- User Distribution -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Users by Role -->
        <div class="bg-white rounded-xl shadow-lg p-6">
            <h2 class="text-xl font-bold text-gray-900 mb-4">Users by Role</h2>
            <div class="space-y-4">
                @foreach($usersByRole as $role)
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                    <span class="font-medium text-gray-900">{{ ucfirst($role->role) }}</span>
                    <div class="flex items-center space-x-4">
                        <span class="text-sm text-gray-600">{{ $role->count }} users</span>
                        <div class="w-24 bg-gray-200 rounded-full h-2">
                            <div class="bg-blue-600 h-2 rounded-full" style="width: {{ ($role->count / $totalUsers) * 100 }}%"></div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Resource Distribution -->
        <div class="bg-white rounded-xl shadow-lg p-6">
            <h2 class="text-xl font-bold text-gray-900 mb-4">Resources by Type</h2>
            <div class="space-y-4">
                @foreach($resourcesByType as $type)
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                    <span class="font-medium text-gray-900">{{ ucfirst(str_replace('_', ' ', $type->type)) }}</span>
                    <div class="flex items-center space-x-4">
                        <span class="text-sm text-gray-600">{{ $type->count }} files</span>
                        <div class="w-24 bg-gray-200 rounded-full h-2">
                            <div class="bg-green-600 h-2 rounded-full" style="width: {{ ($type->count / $totalResources) * 100 }}%"></div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- WAEC Performance -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- WAEC by Subject -->
        <div class="bg-white rounded-xl shadow-lg p-6">
            <h2 class="text-xl font-bold text-gray-900 mb-4">WAEC Questions by Subject</h2>
            <div class="space-y-4">
                @foreach($waecBySubject as $subject)
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                    <span class="font-medium text-gray-900">{{ $subject->subject }}</span>
                    <div class="flex items-center space-x-4">
                        <span class="text-sm text-gray-600">{{ $subject->count }} questions</span>
                        <div class="w-24 bg-gray-200 rounded-full h-2">
                            <div class="bg-orange-600 h-2 rounded-full" style="width: {{ ($subject->count / $totalQuestions) * 100 }}%"></div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- WAEC by Year -->
        <div class="bg-white rounded-xl shadow-lg p-6">
            <h2 class="text-xl font-bold text-gray-900 mb-4">WAEC Questions by Year</h2>
            <div class="space-y-4">
                @foreach($waecByYear->take(5) as $year)
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                    <span class="font-medium text-gray-900">{{ $year->year }}</span>
                    <div class="flex items-center space-x-4">
                        <span class="text-sm text-gray-600">{{ $year->count }} questions</span>
                        <div class="w-24 bg-gray-200 rounded-full h-2">
                            <div class="bg-purple-600 h-2 rounded-full" style="width: {{ ($year->count / $totalQuestions) * 100 }}%"></div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Recent Resources -->
        <div class="bg-white rounded-xl shadow-lg p-6">
            <h2 class="text-xl font-bold text-gray-900 mb-4">Recent Resources</h2>
            <div class="space-y-3">
                @foreach($recentResources as $resource)
                <div class="flex items-center space-x-3 p-2 hover:bg-gray-50 rounded-lg">
                    <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
                        <span class="text-sm">📚</span>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-gray-900 truncate">{{ $resource->title }}</p>
                        <p class="text-xs text-gray-500">by {{ $resource->uploader->name }}</p>
                    </div>
                    <span class="text-xs text-gray-500">{{ $resource->created_at->format('M d') }}</span>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Recent Attempts -->
        <div class="bg-white rounded-xl shadow-lg p-6">
            <h2 class="text-xl font-bold text-gray-900 mb-4">Recent Practice Attempts</h2>
            <div class="space-y-3">
                @foreach($recentAttempts as $attempt)
                <div class="flex items-center space-x-3 p-2 hover:bg-gray-50 rounded-lg">
                    <div class="w-8 h-8 bg-orange-100 rounded-full flex items-center justify-center">
                        <span class="text-sm">📝</span>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-gray-900 truncate">{{ $attempt->student->name }}</p>
                        <p class="text-xs text-gray-500">{{ $attempt->question->subject }} - {{ $attempt->question->year }}</p>
                    </div>
                    <div class="text-right">
                        <span class="text-xs font-medium {{ $attempt->is_correct ? 'text-green-600' : 'text-red-600' }}">
                            {{ $attempt->is_correct ? '✓' : '✗' }}
                        </span>
                        <p class="text-xs text-gray-500">{{ $attempt->created_at->format('M d') }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Recent AI Queries -->
        <div class="bg-white rounded-xl shadow-lg p-6">
            <h2 class="text-xl font-bold text-gray-900 mb-4">Recent AI Queries</h2>
            <div class="space-y-3">
                @foreach($recentAiQueries as $query)
                <div class="flex items-center space-x-3 p-2 hover:bg-gray-50 rounded-lg">
                    <div class="w-8 h-8 bg-purple-100 rounded-full flex items-center justify-center">
                        <span class="text-sm">🤖</span>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-gray-900 truncate">{{ $query->user->name }}</p>
                        <p class="text-xs text-gray-500 truncate">{{ Str::limit($query->question, 30) }}</p>
                    </div>
                    <span class="text-xs text-gray-500">{{ $query->created_at->format('M d') }}</span>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Export and Actions -->
    <div class="bg-white rounded-xl shadow-lg p-6">
        <h2 class="text-xl font-bold text-gray-900 mb-4">Data Export & Actions</h2>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <button onclick="exportData('users')" class="p-4 bg-blue-50 rounded-lg hover:bg-blue-100 transition-colors text-left">
                <div class="text-2xl mb-2">👥</div>
                <div class="font-semibold text-gray-900">Export Users</div>
                <div class="text-sm text-gray-600">Download user data as CSV</div>
            </button>
            
            <button onclick="exportData('resources')" class="p-4 bg-green-50 rounded-lg hover:bg-green-100 transition-colors text-left">
                <div class="text-2xl mb-2">📚</div>
                <div class="font-semibold text-gray-900">Export Resources</div>
                <div class="text-sm text-gray-600">Download resource data as CSV</div>
            </button>
            
            <button onclick="exportData('attempts')" class="p-4 bg-orange-50 rounded-lg hover:bg-orange-100 transition-colors text-left">
                <div class="text-2xl mb-2">📝</div>
                <div class="font-semibold text-gray-900">Export Attempts</div>
                <div class="text-sm text-gray-600">Download practice data as CSV</div>
            </button>
            
            <button onclick="exportData('ai_queries')" class="p-4 bg-purple-50 rounded-lg hover:bg-purple-100 transition-colors text-left">
                <div class="text-2xl mb-2">🤖</div>
                <div class="font-semibold text-gray-900">Export AI Queries</div>
                <div class="text-sm text-gray-600">Download AI interaction data as CSV</div>
            </button>
        </div>
    </div>
</div>

<script>
function exportData(type) {
    window.open(`/analytics/export?type=${type}`, '_blank');
}
</script>
@endsection
