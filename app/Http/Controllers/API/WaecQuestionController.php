<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\WaecQuestion;
use Illuminate\Http\Request;

class WaecQuestionController extends Controller
{
    public function index(Request $request)
    {
        $query = WaecQuestion::query();

        if ($request->has('year')) {
            $query->where('year', $request->year);
        }

        if ($request->has('subject')) {
            $query->where('subject', $request->subject);
        }

        if ($request->has('type')) {
            $query->where('type', $request->type);
        }

        return response()->json($query->get());
    }

    public function show($id)
    {
        $question = WaecQuestion::findOrFail($id);
        return response()->json($question);
    }

    public function store(Request $request)
    {
        $request->validate([
            'year' => 'required|integer|min:2000|max:' . date('Y'),
            'subject' => 'required|string',
            'type' => 'required|in:objective,theory,practical',
            'question_text' => 'required|string',
            'answer' => 'nullable|string',
            'options' => 'nullable|array',
            'correct_option' => 'nullable|string',
        ]);

        $question = WaecQuestion::create($request->all());

        return response()->json($question, 201);
    }

    public function practice(Request $request)
    {
        $request->validate([
            'year' => 'nullable|integer',
            'subject' => 'nullable|string',
            'count' => 'nullable|integer|min:1|max:50',
        ]);

        $query = WaecQuestion::query();

        if ($request->has('year')) {
            $query->where('year', $request->year);
        }

        if ($request->has('subject')) {
            $query->where('subject', $request->subject);
        }

        $questions = $query->inRandomOrder()->limit($request->get('count', 10))->get();

        return response()->json($questions);
    }
}

