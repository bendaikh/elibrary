<template>
    <div class="bg-white rounded-lg shadow-md p-6">
        <h3 class="text-xl font-bold mb-4 text-gray-800">AI Study Assistant</h3>
        
        <div class="mb-4">
            <textarea
                v-model="query"
                @keydown.enter.prevent="askQuestion"
                placeholder="Ask me anything about your studies... (e.g., 'Explain quadratic equations')"
                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none resize-none"
                rows="3"
            ></textarea>
        </div>
        
        <button
            @click="askQuestion"
            :disabled="loading || !query.trim()"
            class="btn-primary w-full disabled:opacity-50 disabled:cursor-not-allowed"
        >
            {{ loading ? 'Thinking...' : 'Ask AI' }}
        </button>
        
        <div v-if="response" class="mt-6 p-4 bg-blue-50 rounded-lg border-l-4 border-blue-500">
            <p class="text-gray-700 whitespace-pre-wrap">{{ response }}</p>
        </div>
        
        <div v-if="history.length > 0" class="mt-6">
            <h4 class="text-sm font-semibold text-gray-600 mb-2">Recent Questions</h4>
            <div class="space-y-2">
                <div
                    v-for="item in history"
                    :key="item.id"
                    class="text-sm text-gray-600 bg-gray-50 p-2 rounded cursor-pointer hover:bg-gray-100"
                    @click="query = item.query; askQuestion()"
                >
                    {{ item.query.substring(0, 50) }}...
                </div>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    data() {
        return {
            query: '',
            response: '',
            loading: false,
            history: []
        }
    },
    mounted() {
        this.loadHistory();
    },
    methods: {
        async askQuestion() {
            if (!this.query.trim()) return;
            
            this.loading = true;
            try {
                const response = await axios.post('/api/ai/ask', {
                    query: this.query
                });
                
                this.response = response.data.response;
                this.query = '';
                this.loadHistory();
            } catch (error) {
                console.error('Error asking question:', error);
                alert('Failed to get AI response. Please try again.');
            } finally {
                this.loading = false;
            }
        },
        async loadHistory() {
            try {
                const response = await axios.get('/api/ai/history');
                this.history = response.data.slice(0, 5);
            } catch (error) {
                console.error('Error loading history:', error);
            }
        }
    }
}
</script>
