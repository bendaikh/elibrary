<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\AiQuery;
use Illuminate\Http\Request;

class AiAssistantController extends Controller
{
    public function ask(Request $request)
    {
        $request->validate([
            'query' => 'required|string|max:1000',
            'context_type' => 'nullable|string',
            'context_id' => 'nullable|integer',
        ]);

        $user = auth()->user();
        $query = $request->query;

        // Simulated AI response (replace with actual AI integration)
        $response = $this->generateAiResponse($query, $request->context_type, $request->context_id);

        $aiQuery = AiQuery::create([
            'user_id' => $user->id,
            'query' => $query,
            'response' => $response,
            'context_type' => $request->context_type,
            'context_id' => $request->context_id,
        ]);

        return response()->json([
            'query' => $query,
            'response' => $response,
            'id' => $aiQuery->id,
        ]);
    }

    private function generateAiResponse($query, $contextType = null, $contextId = null)
    {
        // This is a placeholder - integrate with actual AI service (OpenAI, etc.)
        $queryLower = strtolower($query);

        if (str_contains($queryLower, 'quadratic') || str_contains($queryLower, 'equation')) {
            return "A quadratic equation is a polynomial equation of degree 2, typically written as ax² + bx + c = 0. To solve it, you can use the quadratic formula: x = (-b ± √(b² - 4ac)) / 2a. The discriminant (b² - 4ac) tells us about the nature of the roots.";
        }

        if (str_contains($queryLower, 'waec') || str_contains($queryLower, 'exam')) {
            return "WAEC/WASSCE exams are standardized tests. You can practice with past questions in your library. Focus on understanding the question patterns and time management. Review past questions by subject and year to identify common topics.";
        }

        if (str_contains($queryLower, 'study') || str_contains($queryLower, 'learn')) {
            return "Here are some effective study tips:\n1. Create a study schedule\n2. Use active recall techniques\n3. Practice with past questions\n4. Take breaks regularly\n5. Review and summarize key concepts\n\nWould you like resources on a specific subject?";
        }

        return "I'm here to help with your studies! You can ask me about:\n- Specific subjects (Math, English, Science, etc.)\n- WAEC past questions\n- Study strategies\n- Concepts explanations\n\nWhat would you like to learn about today?";
    }

    public function history()
    {
        $queries = AiQuery::where('user_id', auth()->id())
            ->latest()
            ->limit(50)
            ->get();

        return response()->json($queries);
    }
}

