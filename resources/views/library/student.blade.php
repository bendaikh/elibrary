@extends('layouts.app')

@section('content')
<div class="space-y-8">
    <!-- Header -->
    <div class="bg-gradient-to-r from-blue-600 to-purple-600 rounded-2xl p-8 text-white">
        <h1 class="text-3xl font-bold mb-2">📚 Digital Library</h1>
        <p class="text-blue-100">Access thousands of educational resources, textbooks, and study materials</p>
    </div>

    <!-- Search and Filters -->
    <div class="bg-white rounded-xl shadow-lg p-6">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Search</label>
                <input type="text" id="searchInput" placeholder="Search resources..." 
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Subject</label>
                <select id="subjectFilter" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">All Subjects</option>
                    @foreach($subjects as $subject)
                        <option value="{{ $subject }}">{{ $subject }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Class Level</label>
                <select id="classFilter" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">All Levels</option>
                    @foreach($classLevels as $level)
                        <option value="{{ $level }}">{{ $level }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Type</label>
                <select id="typeFilter" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">All Types</option>
                    @foreach($resourceTypes as $type)
                        <option value="{{ $type }}">{{ ucfirst(str_replace('_', ' ', $type)) }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <button onclick="filterResources()" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition-colors">
            🔍 Apply Filters
        </button>
    </div>

    <!-- Resources Grid -->
    <div class="bg-white rounded-xl shadow-lg p-6">
        <h2 class="text-2xl font-bold text-gray-900 mb-6">Available Resources</h2>
        
        <div id="resourcesGrid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($resources as $resource)
            <div class="bg-gray-50 rounded-xl p-6 hover:shadow-lg transition-shadow border border-gray-200">
                <div class="flex items-start justify-between mb-4">
                    <div class="flex-1">
                        <h3 class="text-lg font-semibold text-gray-900 mb-2">{{ $resource->title }}</h3>
                        <p class="text-sm text-gray-600 mb-2">{{ $resource->description }}</p>
                    </div>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                        {{ ucfirst(str_replace('_', ' ', $resource->type)) }}
                    </span>
                </div>
                
                <div class="space-y-2 mb-4">
                    <div class="flex items-center text-sm text-gray-600">
                        <span class="font-medium">Subject:</span>
                        <span class="ml-2">{{ $resource->subject }}</span>
                    </div>
                    <div class="flex items-center text-sm text-gray-600">
                        <span class="font-medium">Class:</span>
                        <span class="ml-2">{{ $resource->class_level }}</span>
                    </div>
                    <div class="flex items-center text-sm text-gray-600">
                        <span class="font-medium">Uploaded by:</span>
                        <span class="ml-2">{{ $resource->uploader->name }}</span>
                    </div>
                </div>
                
                <div class="flex items-center justify-between">
                    <span class="text-xs text-gray-500">{{ $resource->created_at->format('M d, Y') }}</span>
                    <a href="{{ Storage::url($resource->file_path) }}" target="_blank" 
                       class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors text-sm">
                        📥 Download
                    </a>
                </div>
            </div>
            @empty
            <div class="col-span-full text-center py-12">
                <div class="text-6xl mb-4">📚</div>
                <h3 class="text-xl font-semibold text-gray-900 mb-2">No resources found</h3>
                <p class="text-gray-600">Try adjusting your search filters or check back later for new resources.</p>
            </div>
            @endforelse
        </div>
        
        @if($resources->hasPages())
        <div class="mt-8">
            {{ $resources->links() }}
        </div>
        @endif
    </div>
</div>

<script>
function filterResources() {
    const search = document.getElementById('searchInput').value;
    const subject = document.getElementById('subjectFilter').value;
    const classLevel = document.getElementById('classFilter').value;
    const type = document.getElementById('typeFilter').value;
    
    fetch('/library/filter', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            search: search,
            subject: subject,
            class_level: classLevel,
            type: type
        })
    })
    .then(response => response.json())
    .then(data => {
        updateResourcesGrid(data.data);
    })
    .catch(error => {
        console.error('Error:', error);
    });
}

function updateResourcesGrid(resources) {
    const grid = document.getElementById('resourcesGrid');
    
    if (resources.length === 0) {
        grid.innerHTML = `
            <div class="col-span-full text-center py-12">
                <div class="text-6xl mb-4">📚</div>
                <h3 class="text-xl font-semibold text-gray-900 mb-2">No resources found</h3>
                <p class="text-gray-600">Try adjusting your search filters.</p>
            </div>
        `;
        return;
    }
    
    grid.innerHTML = resources.map(resource => `
        <div class="bg-gray-50 rounded-xl p-6 hover:shadow-lg transition-shadow border border-gray-200">
            <div class="flex items-start justify-between mb-4">
                <div class="flex-1">
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">${resource.title}</h3>
                    <p class="text-sm text-gray-600 mb-2">${resource.description}</p>
                </div>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                    ${resource.type.replace('_', ' ').replace(/\b\w/g, l => l.toUpperCase())}
                </span>
            </div>
            
            <div class="space-y-2 mb-4">
                <div class="flex items-center text-sm text-gray-600">
                    <span class="font-medium">Subject:</span>
                    <span class="ml-2">${resource.subject}</span>
                </div>
                <div class="flex items-center text-sm text-gray-600">
                    <span class="font-medium">Class:</span>
                    <span class="ml-2">${resource.class_level}</span>
                </div>
                <div class="flex items-center text-sm text-gray-600">
                    <span class="font-medium">Uploaded by:</span>
                    <span class="ml-2">${resource.uploader.name}</span>
                </div>
            </div>
            
            <div class="flex items-center justify-between">
                <span class="text-xs text-gray-500">${new Date(resource.created_at).toLocaleDateString()}</span>
                <a href="/storage/${resource.file_path}" target="_blank" 
                   class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors text-sm">
                    📥 Download
                </a>
            </div>
        </div>
    `).join('');
}
</script>
@endsection
