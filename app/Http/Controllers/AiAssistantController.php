<?php

namespace App\Http\Controllers;

use App\Models\AiQuery;
use Illuminate\Http\Request;

class AiAssistantController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        if ($user->isStudent()) {
            return $this->studentAi();
        } elseif ($user->isTeacher()) {
            return $this->teacherAi();
        } else {
            return $this->adminAi();
        }
    }

    private function studentAi()
    {
        $recentQueries = AiQuery::where('user_id', auth()->id())
            ->latest()
            ->limit(10)
            ->get();

        $totalQueries = AiQuery::where('user_id', auth()->id())->count();

        return view('ai.student', compact('recentQueries', 'totalQueries'));
    }

    private function teacherAi()
    {
        $recentQueries = AiQuery::where('user_id', auth()->id())
            ->latest()
            ->limit(10)
            ->get();

        $totalQueries = AiQuery::where('user_id', auth()->id())->count();
        $allQueries = AiQuery::with('user')
            ->latest()
            ->paginate(15);

        return view('ai.teacher', compact('recentQueries', 'totalQueries', 'allQueries'));
    }

    private function adminAi()
    {
        $recentQueries = AiQuery::with('user')
            ->latest()
            ->limit(10)
            ->get();

        $totalQueries = AiQuery::count();
        $allQueries = AiQuery::with('user')
            ->latest()
            ->paginate(20);

        $queriesByUser = AiQuery::with('user')
            ->selectRaw('user_id, count(*) as query_count')
            ->groupBy('user_id')
            ->orderBy('query_count', 'desc')
            ->limit(10)
            ->get();

        $averageResponseTime = AiQuery::avg('response_time') ?? 0;

        return view('ai.admin', compact('recentQueries', 'totalQueries', 'allQueries', 'queriesByUser', 'averageResponseTime'));
    }

    public function ask(Request $request)
    {
        $request->validate([
            'question' => 'required|string|max:1000'
        ]);

        // Simulate AI response (in real implementation, this would call an AI service)
        $aiResponse = $this->generateAiResponse($request->question);

        $query = AiQuery::create([
            'user_id' => auth()->id(),
            'query' => $request->question,
            'response' => $aiResponse,
            'response_time' => rand(500, 2000) // Simulate response time in milliseconds
        ]);

        return response()->json([
            'query' => $query,
            'response' => $aiResponse
        ]);
    }

    public function history()
    {
        $queries = AiQuery::where('user_id', auth()->id())
            ->latest()
            ->paginate(20);

        return response()->json($queries);
    }

    private function generateAiResponse($question)
    {
        // Simple keyword-based responses for demonstration
        $question = strtolower($question);
        
        if (strpos($question, 'math') !== false || strpos($question, 'mathematics') !== false) {
            return "I can help you with mathematics! I can assist with algebra, geometry, calculus, and other math topics. What specific math problem are you working on?";
        }
        
        if (strpos($question, 'english') !== false || strpos($question, 'grammar') !== false) {
            return "I'm here to help with English! I can assist with grammar, literature analysis, essay writing, and language skills. What would you like to work on?";
        }
        
        if (strpos($question, 'science') !== false || strpos($question, 'physics') !== false || strpos($question, 'chemistry') !== false || strpos($question, 'biology') !== false) {
            return "I can help you with science subjects! Whether it's physics, chemistry, biology, or general science concepts, I'm here to assist. What specific topic interests you?";
        }
        
        if (strpos($question, 'waec') !== false || strpos($question, 'exam') !== false || strpos($question, 'test') !== false) {
            return "I can help you prepare for WAEC and other exams! I can provide study tips, explain difficult concepts, and help you practice with sample questions. What subject would you like to focus on?";
        }
        
        if (strpos($question, 'study') !== false || strpos($question, 'learn') !== false) {
            return "I'm here to help you study effectively! I can provide study strategies, explain concepts, and help you understand difficult topics. What would you like to learn about?";
        }
        
        // Default response
        return "I'm your AI study assistant! I can help you with various subjects including Mathematics, English, Science, and WAEC preparation. I can also provide study tips and explain difficult concepts. How can I assist you today?";
    }
}
