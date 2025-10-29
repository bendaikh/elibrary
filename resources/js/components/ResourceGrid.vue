<template>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <div
            v-for="resource in resources"
            :key="resource.id"
            class="card cursor-pointer transform hover:scale-105"
            @click="viewResource(resource)"
        >
            <div class="h-48 bg-gradient-to-br from-blue-400 to-purple-500 flex items-center justify-center">
                <span class="text-white text-6xl">{{ getResourceIcon(resource.type) }}</span>
            </div>
            <div class="p-5">
                <h3 class="text-lg font-bold text-gray-800 mb-2">{{ resource.title }}</h3>
                <p class="text-sm text-gray-600 mb-2">{{ resource.subject }} • {{ resource.class_level }}</p>
                <span class="inline-block px-3 py-1 bg-blue-100 text-blue-800 text-xs rounded-full">
                    {{ formatType(resource.type) }}
                </span>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    props: {
        resources: {
            type: Array,
            required: true
        }
    },
    methods: {
        viewResource(resource) {
            if (resource.file_url) {
                window.open(`/storage/${resource.file_url}`, '_blank');
            }
        },
        getResourceIcon(type) {
            const icons = {
                textbook: '📚',
                journal: '📄',
                video: '🎥',
                past_question: '📝',
                teacher_notes: '📋'
            };
            return icons[type] || '📑';
        },
        formatType(type) {
            return type.replace('_', ' ').replace(/\b\w/g, l => l.toUpperCase());
        }
    }
}
</script>

