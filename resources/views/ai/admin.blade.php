@extends('layouts.app')

@section('content')
<div class="space-y-8">
    <!-- Header -->
    <div class="bg-gradient-to-r from-red-600 to-purple-600 rounded-2xl p-8 text-white">
        <h1 class="text-3xl font-bold mb-2">🤖 AI Assistant Administration</h1>
        <p class="text-red-100">Monitor AI performance and manage system interactions</p>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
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
                <div class="p-3 bg-blue-100 rounded-lg">
                    <span class="text-2xl">👥</span>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Active Users</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $queriesByUser->count() }}</p>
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
                    <p class="text-2xl font-bold text-gray-900">{{ $averageResponseTime > 0 ? number_format($averageResponseTime, 0) . 'ms' : 'N/A' }}</p>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-xl shadow-lg p-6">
            <div class="flex items-center">
                <div class="p-3 bg-orange-100 rounded-lg">
                    <span class="text-2xl">📊</span>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Today's Queries</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $recentQueries->count() }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Top Users -->
    <div class="bg-white rounded-xl shadow-lg p-6">
        <h2 class="text-2xl font-bold text-gray-900 mb-6">Most Active Users</h2>
        
        <div class="space-y-4">
            @foreach($queriesByUser as $userQuery)
            <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                <div class="flex items-center space-x-4">
                    <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                        <span class="text-lg font-semibold text-blue-800">{{ substr($userQuery->user->name, 0, 1) }}</span>
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-900">{{ $userQuery->user->name }}</h3>
                        <p class="text-sm text-gray-600">{{ ucfirst($userQuery->user->role) }}</p>
                    </div>
                </div>
                <div class="text-right">
                    <div class="text-2xl font-bold text-gray-900">{{ $userQuery->query_count }}</div>
                    <div class="text-sm text-gray-600">queries</div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="bg-white rounded-xl shadow-lg p-6">
        <h2 class="text-2xl font-bold text-gray-900 mb-6">Recent AI Interactions</h2>
        
        <div class="space-y-4">
            @foreach($recentQueries as $query)
            <div class="bg-gray-50 rounded-lg p-4">
                <div class="flex items-start justify-between">
                    <div class="flex-1">
                        <div class="flex items-center space-x-3 mb-2">
                            <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
                                <span class="text-sm font-medium text-blue-800">{{ substr($query->user->name, 0, 1) }}</span>
                            </div>
                            <div>
                                <h3 class="font-semibold text-gray-900">{{ $query->user->name }}</h3>
                                <p class="text-sm text-gray-600">{{ ucfirst($query->user->role) }}</p>
                            </div>
                        </div>
                        <div class="ml-11">
                            <p class="text-sm text-gray-800 mb-2"><strong>Q:</strong> {{ Str::limit($query->question, 100) }}</p>
                            <p class="text-sm text-gray-600"><strong>A:</strong> {{ Str::limit($query->response, 120) }}</p>
                        </div>
                    </div>
                    <div class="text-xs text-gray-500 ml-4">
                        {{ $query->created_at->format('M d, H:i') }}
                        <br>
                        {{ $query->response_time ? $query->response_time . 'ms' : 'N/A' }}
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <!-- All Queries Management -->
    <div class="bg-white rounded-xl shadow-lg p-6">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-bold text-gray-900">All AI Queries</h2>
            <div class="flex space-x-3">
                <button onclick="exportQueries()" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors">
                    📤 Export Data
                </button>
                <button onclick="clearOldQueries()" class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition-colors">
                    🗑️ Clear Old Queries
                </button>
            </div>
        </div>
        
        <!-- Filters -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">User Role</label>
                <select id="roleFilter" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent">
                    <option value="">All Roles</option>
                    <option value="student">Students</option>
                    <option value="teacher">Teachers</option>
                    <option value="admin">Admins</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Date Range</label>
                <select id="dateFilter" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent">
                    <option value="">All Time</option>
                    <option value="today">Today</option>
                    <option value="week">This Week</option>
                    <option value="month">This Month</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Search</label>
                <input type="text" id="searchInput" placeholder="Search queries..." 
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent">
            </div>
        </div>
        
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">User</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Question</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Response</th>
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
                            <div class="text-sm text-gray-900 max-w-xs truncate">{{ $query->question }}</div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-sm text-gray-600 max-w-xs truncate">{{ $query->response }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $query->response_time ? $query->response_time . 'ms' : 'N/A' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $query->created_at->format('M d, H:i') }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <button onclick="viewQuery({{ $query->id }})" 
                                    class="text-blue-600 hover:text-blue-900 mr-3">View</button>
                            <button onclick="deleteQuery({{ $query->id }})" 
                                    class="text-red-600 hover:text-red-900">Delete</button>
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

    <!-- System Performance -->
    <div class="bg-white rounded-xl shadow-lg p-6">
        <h2 class="text-2xl font-bold text-gray-900 mb-6">System Performance</h2>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Response Time Distribution</h3>
                <div class="space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-600">Fast (< 1s)</span>
                        <div class="w-32 bg-gray-200 rounded-full h-2">
                            <div class="bg-green-600 h-2 rounded-full" style="width: 75%"></div>
                        </div>
                        <span class="text-sm text-gray-900">75%</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-600">Medium (1-3s)</span>
                        <div class="w-32 bg-gray-200 rounded-full h-2">
                            <div class="bg-yellow-600 h-2 rounded-full" style="width: 20%"></div>
                        </div>
                        <span class="text-sm text-gray-900">20%</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-600">Slow (> 3s)</span>
                        <div class="w-32 bg-gray-200 rounded-full h-2">
                            <div class="bg-red-600 h-2 rounded-full" style="width: 5%"></div>
                        </div>
                        <span class="text-sm text-gray-900">5%</span>
                    </div>
                </div>
            </div>
            
            <div>
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Query Categories</h3>
                <div class="space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-600">Mathematics</span>
                        <span class="text-sm text-gray-900">35%</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-600">Science</span>
                        <span class="text-sm text-gray-900">25%</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-600">English</span>
                        <span class="text-sm text-gray-900">20%</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-600">Other</span>
                        <span class="text-sm text-gray-900">20%</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function viewQuery(id) {
    // Implementation for viewing query details
    console.log('View query:', id);
}

function deleteQuery(id) {
    if (confirm('Are you sure you want to delete this query?')) {
        // Implementation for deleting query
        console.log('Delete query:', id);
    }
}

function exportQueries() {
    // Implementation for exporting queries
    console.log('Export queries');
}

function clearOldQueries() {
    if (confirm('Are you sure you want to clear old queries? This action cannot be undone.')) {
        // Implementation for clearing old queries
        console.log('Clear old queries');
    }
}
</script>
@endsection
