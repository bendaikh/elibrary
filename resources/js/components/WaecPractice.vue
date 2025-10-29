<template>
    <div class="bg-white rounded-lg shadow-md p-6">
        <h3 class="text-xl font-bold mb-4 text-gray-800">WAEC Practice Test</h3>
        
        <div v-if="!started" class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Subject</label>
                <select v-model="selectedSubject" class="input-field">
                    <option value="">All Subjects</option>
                    <option v-for="subject in subjects" :key="subject" :value="subject">
                        {{ subject }}
                    </option>
                </select>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Year</label>
                <select v-model="selectedYear" class="input-field">
                    <option value="">All Years</option>
                    <option v-for="year in years" :key="year" :value="year">
                        {{ year }}
                    </option>
                </select>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Number of Questions</label>
                <input type="number" v-model="questionCount" min="1" max="50" class="input-field" />
            </div>
            
            <button @click="startPractice" class="btn-primary w-full">
                Start Practice Test
            </button>
        </div>
        
        <div v-else class="space-y-4">
            <div class="flex justify-between items-center mb-4">
                <span class="text-sm text-gray-600">
                    Question {{ currentIndex + 1 }} of {{ questions.length }}
                </span>
                <span class="text-sm font-semibold text-blue-600">
                    Score: {{ score }} / {{ questions.length }}
                </span>
            </div>
            
            <div v-if="currentQuestion" class="bg-gray-50 p-4 rounded-lg">
                <p class="text-gray-800 mb-4">{{ currentQuestion.question_text }}</p>
                
                <div v-if="currentQuestion.type === 'objective' && currentQuestion.options" class="space-y-2">
                    <label
                        v-for="(option, index) in currentQuestion.options"
                        :key="index"
                        class="flex items-center p-3 bg-white rounded-lg border-2 cursor-pointer hover:border-blue-400"
                        :class="selectedAnswer === option ? 'border-blue-500' : 'border-gray-200'"
                    >
                        <input
                            type="radio"
                            :value="option"
                            v-model="selectedAnswer"
                            class="mr-3"
                        />
                        <span>{{ option }}</span>
                    </label>
                </div>
                
                <div v-else class="space-y-2">
                    <textarea
                        v-model="selectedAnswer"
                        placeholder="Type your answer here..."
                        class="input-field"
                        rows="4"
                    ></textarea>
                </div>
                
                <div v-if="showResult" class="mt-4 p-4 rounded-lg" :class="isCorrect ? 'bg-green-50 border-l-4 border-green-500' : 'bg-red-50 border-l-4 border-red-500'">
                    <p class="font-semibold mb-2">{{ isCorrect ? '✓ Correct!' : '✗ Incorrect' }}</p>
                    <p v-if="currentQuestion.explanation" class="text-sm text-gray-700">
                        {{ currentQuestion.explanation }}
                    </p>
                </div>
                
                <div class="mt-6 flex gap-3">
                    <button
                        v-if="!showResult"
                        @click="submitAnswer"
                        class="btn-primary flex-1"
                    >
                        Submit Answer
                    </button>
                    <button
                        v-else
                        @click="nextQuestion"
                        class="btn-primary flex-1"
                    >
                        {{ currentIndex + 1 === questions.length ? 'Finish' : 'Next Question' }}
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    props: {
        subjects: Array,
        years: Array
    },
    data() {
        return {
            selectedSubject: '',
            selectedYear: '',
            questionCount: 10,
            started: false,
            questions: [],
            currentIndex: 0,
            selectedAnswer: '',
            showResult: false,
            isCorrect: false,
            score: 0
        }
    },
    computed: {
        currentQuestion() {
            return this.questions[this.currentIndex] || null;
        }
    },
    methods: {
        async startPractice() {
            try {
                const response = await axios.post('/api/waec-questions/practice', {
                    subject: this.selectedSubject || null,
                    year: this.selectedYear || null,
                    count: this.questionCount
                });
                
                this.questions = response.data;
                this.started = true;
                this.currentIndex = 0;
                this.selectedAnswer = '';
                this.showResult = false;
                this.score = 0;
            } catch (error) {
                console.error('Error starting practice:', error);
                alert('Failed to load questions. Please try again.');
            }
        },
        async submitAnswer() {
            if (!this.selectedAnswer.trim()) {
                alert('Please select or enter an answer');
                return;
            }
            
            try {
                const response = await axios.post('/api/attempts/submit', {
                    question_id: this.currentQuestion.id,
                    response: this.selectedAnswer
                });
                
                this.showResult = true;
                this.isCorrect = response.data.is_correct;
                if (this.isCorrect) {
                    this.score++;
                }
            } catch (error) {
                console.error('Error submitting answer:', error);
                alert('Failed to submit answer. Please try again.');
            }
        },
        nextQuestion() {
            if (this.currentIndex + 1 < this.questions.length) {
                this.currentIndex++;
                this.selectedAnswer = '';
                this.showResult = false;
            } else {
                this.finishTest();
            }
        },
        finishTest() {
            alert(`Test completed! Your score: ${this.score}/${this.questions.length}`);
            this.started = false;
            this.questions = [];
            this.currentIndex = 0;
            this.score = 0;
        }
    }
}
</script>

