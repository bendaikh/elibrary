<?php

namespace App\Http\Controllers;

use App\Models\WaecQuestion;
use App\Models\StudentAttempt;
use Illuminate\Http\Request;

class WaecController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        if ($user->isStudent()) {
            return $this->studentWaec();
        } elseif ($user->isTeacher()) {
            return $this->teacherWaec();
        } else {
            return $this->adminWaec();
        }
    }

    private function studentWaec()
    {
        $subjects = WaecQuestion::distinct()->pluck('subject')->sort()->values();
        $years = WaecQuestion::distinct()->pluck('year')->sortDesc()->values();
        
        $recentAttempts = StudentAttempt::where('student_id', auth()->id())
            ->with('question')
            ->latest()
            ->limit(5)
            ->get();

        $totalAttempts = StudentAttempt::where('student_id', auth()->id())->count();
        $correctAnswers = StudentAttempt::where('student_id', auth()->id())
            ->where('is_correct', true)
            ->count();
        $accuracy = $totalAttempts > 0 ? round(($correctAnswers / $totalAttempts) * 100, 2) : 0;

        return view('waec.student', compact('subjects', 'years', 'recentAttempts', 'totalAttempts', 'accuracy'));
    }

    private function teacherWaec()
    {
        $subjects = WaecQuestion::distinct()->pluck('subject')->sort()->values();
        $years = WaecQuestion::distinct()->pluck('year')->sortDesc()->values();
        
        $questions = WaecQuestion::with('attempts')
            ->latest()
            ->paginate(15);

        $totalQuestions = WaecQuestion::count();
        $totalAttempts = StudentAttempt::count();
        $averageScore = StudentAttempt::avg('score') ?? 0;

        return view('waec.teacher', compact('subjects', 'years', 'questions', 'totalQuestions', 'totalAttempts', 'averageScore'));
    }

    private function adminWaec()
    {
        $subjects = WaecQuestion::distinct()->pluck('subject')->sort()->values();
        $years = WaecQuestion::distinct()->pluck('year')->sortDesc()->values();
        
        $questions = WaecQuestion::with('attempts')
            ->latest()
            ->paginate(20);

        $totalQuestions = WaecQuestion::count();
        $totalAttempts = StudentAttempt::count();
        $averageScore = StudentAttempt::avg('score') ?? 0;
        $totalStudents = StudentAttempt::distinct('student_id')->count();

        return view('waec.admin', compact('subjects', 'years', 'questions', 'totalQuestions', 'totalAttempts', 'averageScore', 'totalStudents'));
    }

    public function practice(Request $request)
    {
        $request->validate([
            'subject' => 'required|string',
            'year' => 'nullable|integer',
            'count' => 'integer|min:1|max:50'
        ]);

        $query = WaecQuestion::query();

        if ($request->filled('subject')) {
            $query->where('subject', $request->subject);
        }

        if ($request->filled('year')) {
            $query->where('year', $request->year);
        }

        $questions = $query->inRandomOrder()
            ->limit($request->get('count', 10))
            ->get();

        return response()->json($questions);
    }

    public function submitAttempt(Request $request)
    {
        $request->validate([
            'question_id' => 'required|exists:waec_questions,id',
            'selected_answer' => 'required|string',
        ]);

        $question = WaecQuestion::findOrFail($request->question_id);
        $isCorrect = $question->correct_option === $request->selected_answer;
        $score = $isCorrect ? $question->marks : 0;

        $attempt = StudentAttempt::create([
            'student_id' => auth()->id(),
            'question_id' => $request->question_id,
            'response' => $request->selected_answer,
            'is_correct' => $isCorrect,
            'score' => $score,
        ]);

        return response()->json([
            'attempt' => $attempt,
            'correct_answer' => $question->correct_option,
            'explanation' => $question->explanation
        ]);
    }
}
