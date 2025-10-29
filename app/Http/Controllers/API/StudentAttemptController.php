<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\StudentAttempt;
use App\Models\WaecQuestion;
use Illuminate\Http\Request;

class StudentAttemptController extends Controller
{
    public function submit(Request $request)
    {
        $request->validate([
            'question_id' => 'required|exists:waec_questions,id',
            'response' => 'nullable|string',
        ]);

        $question = WaecQuestion::findOrFail($request->question_id);
        $user = auth()->user();

        $isCorrect = false;
        $score = 0;

        if ($question->type === 'objective' && $request->has('response')) {
            $isCorrect = strtolower(trim($request->response)) === strtolower(trim($question->correct_option));
            $score = $isCorrect ? $question->marks : 0;
        }

        $attempt = StudentAttempt::create([
            'student_id' => $user->id,
            'question_id' => $question->id,
            'response' => $request->response,
            'score' => $score,
            'is_correct' => $isCorrect,
        ]);

        return response()->json([
            'attempt' => $attempt,
            'is_correct' => $isCorrect,
            'correct_answer' => $question->correct_option,
            'explanation' => $question->explanation,
        ]);
    }

    public function history(Request $request)
    {
        $query = StudentAttempt::where('student_id', auth()->id())
            ->with('question');

        if ($request->has('subject')) {
            $query->whereHas('question', function ($q) use ($request) {
                $q->where('subject', $request->subject);
            });
        }

        return response()->json($query->latest()->get());
    }

    public function analytics()
    {
        $studentId = auth()->id();

        $totalAttempts = StudentAttempt::where('student_id', $studentId)->count();
        $correctAttempts = StudentAttempt::where('student_id', $studentId)->where('is_correct', true)->count();
        $totalScore = StudentAttempt::where('student_id', $studentId)->sum('score');

        $subjectStats = StudentAttempt::where('student_id', $studentId)
            ->join('waec_questions', 'student_attempts.question_id', '=', 'waec_questions.id')
            ->selectRaw('waec_questions.subject, COUNT(*) as total, SUM(CASE WHEN student_attempts.is_correct THEN 1 ELSE 0 END) as correct')
            ->groupBy('waec_questions.subject')
            ->get();

        return response()->json([
            'total_attempts' => $totalAttempts,
            'correct_attempts' => $correctAttempts,
            'accuracy' => $totalAttempts > 0 ? round(($correctAttempts / $totalAttempts) * 100, 2) : 0,
            'total_score' => $totalScore,
            'subject_stats' => $subjectStats,
        ]);
    }
}

