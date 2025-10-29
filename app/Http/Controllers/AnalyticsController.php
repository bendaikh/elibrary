<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Resource;
use App\Models\WaecQuestion;
use App\Models\StudentAttempt;
use App\Models\AiQuery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AnalyticsController extends Controller
{
    public function __construct()
    {
        $this->middleware('role:admin');
    }

    public function index()
    {
        // Basic statistics
        $totalUsers = User::count();
        $totalResources = Resource::count();
        $totalQuestions = WaecQuestion::count();
        $totalAttempts = StudentAttempt::count();
        $totalAiQueries = AiQuery::count();

        // User statistics
        $usersByRole = User::select('role', DB::raw('count(*) as count'))
            ->groupBy('role')
            ->get();

        $recentUsers = User::latest()->limit(10)->get();

        // Resource statistics
        $resourcesByType = Resource::select('type', DB::raw('count(*) as count'))
            ->groupBy('type')
            ->get();

        $resourcesBySubject = Resource::select('subject', DB::raw('count(*) as count'))
            ->groupBy('subject')
            ->orderBy('count', 'desc')
            ->limit(10)
            ->get();

        $publishedVsUnpublished = [
            'published' => Resource::where('is_published', true)->count(),
            'unpublished' => Resource::where('is_published', false)->count()
        ];

        // WAEC statistics
        $waecBySubject = WaecQuestion::select('subject', DB::raw('count(*) as count'))
            ->groupBy('subject')
            ->orderBy('count', 'desc')
            ->get();

        $waecByYear = WaecQuestion::select('year', DB::raw('count(*) as count'))
            ->groupBy('year')
            ->orderBy('year', 'desc')
            ->get();

        $averageScore = StudentAttempt::avg('score') ?? 0;
        $totalCorrectAnswers = StudentAttempt::where('is_correct', true)->count();
        $accuracyRate = $totalAttempts > 0 ? round(($totalCorrectAnswers / $totalAttempts) * 100, 2) : 0;

        // AI Assistant statistics
        $aiQueriesByUser = AiQuery::select('user_id', DB::raw('count(*) as query_count'))
            ->with('user')
            ->groupBy('user_id')
            ->orderBy('query_count', 'desc')
            ->limit(10)
            ->get();

        $averageResponseTime = AiQuery::avg('response_time') ?? 0;

        // Recent activity
        $recentResources = Resource::with('uploader')->latest()->limit(5)->get();
        $recentAttempts = StudentAttempt::with(['student', 'question'])->latest()->limit(5)->get();
        $recentAiQueries = AiQuery::with('user')->latest()->limit(5)->get();

        // Monthly statistics for charts
        $monthlyUsers = User::select(
                DB::raw('DATE_FORMAT(created_at, "%Y-%m") as month'),
                DB::raw('count(*) as count')
            )
            ->where('created_at', '>=', now()->subMonths(12))
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        $monthlyResources = Resource::select(
                DB::raw('DATE_FORMAT(created_at, "%Y-%m") as month'),
                DB::raw('count(*) as count')
            )
            ->where('created_at', '>=', now()->subMonths(12))
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        $monthlyAttempts = StudentAttempt::select(
                DB::raw('DATE_FORMAT(created_at, "%Y-%m") as month'),
                DB::raw('count(*) as count')
            )
            ->where('created_at', '>=', now()->subMonths(12))
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        return view('analytics.admin', compact(
            'totalUsers', 'totalResources', 'totalQuestions', 'totalAttempts', 'totalAiQueries',
            'usersByRole', 'recentUsers',
            'resourcesByType', 'resourcesBySubject', 'publishedVsUnpublished',
            'waecBySubject', 'waecByYear', 'averageScore', 'accuracyRate',
            'aiQueriesByUser', 'averageResponseTime',
            'recentResources', 'recentAttempts', 'recentAiQueries',
            'monthlyUsers', 'monthlyResources', 'monthlyAttempts'
        ));
    }

    public function export(Request $request)
    {
        $type = $request->get('type', 'users');
        
        switch ($type) {
            case 'users':
                return $this->exportUsers();
            case 'resources':
                return $this->exportResources();
            case 'attempts':
                return $this->exportAttempts();
            case 'ai_queries':
                return $this->exportAiQueries();
            default:
                return response()->json(['error' => 'Invalid export type'], 400);
        }
    }

    private function exportUsers()
    {
        $users = User::select('name', 'email', 'role', 'class_level', 'created_at')
            ->get();

        $csv = "Name,Email,Role,Class Level,Created At\n";
        foreach ($users as $user) {
            $csv .= "{$user->name},{$user->email},{$user->role},{$user->class_level},{$user->created_at}\n";
        }

        return response()->streamDownload(function () use ($csv) {
            echo $csv;
        }, 'users_export.csv');
    }

    private function exportResources()
    {
        $resources = Resource::with('uploader')
            ->select('title', 'subject', 'class_level', 'type', 'is_published', 'created_at', 'uploaded_by')
            ->get();

        $csv = "Title,Subject,Class Level,Type,Published,Uploaded By,Created At\n";
        foreach ($resources as $resource) {
            $csv .= "{$resource->title},{$resource->subject},{$resource->class_level},{$resource->type}," . 
                   ($resource->is_published ? 'Yes' : 'No') . ",{$resource->uploader->name},{$resource->created_at}\n";
        }

        return response()->streamDownload(function () use ($csv) {
            echo $csv;
        }, 'resources_export.csv');
    }

    private function exportAttempts()
    {
        $attempts = StudentAttempt::with(['student', 'question'])
            ->select('student_id', 'question_id', 'response', 'is_correct', 'score', 'created_at')
            ->get();

        $csv = "Student,Subject,Year,Selected Answer,Correct,Score,Date\n";
        foreach ($attempts as $attempt) {
            $csv .= "{$attempt->student->name},{$attempt->question->subject},{$attempt->question->year}," .
                   "{$attempt->response}," . ($attempt->is_correct ? 'Yes' : 'No') . 
                   ",{$attempt->score},{$attempt->created_at}\n";
        }

        return response()->streamDownload(function () use ($csv) {
            echo $csv;
        }, 'attempts_export.csv');
    }

    private function exportAiQueries()
    {
        $queries = AiQuery::with('user')
            ->select('user_id', 'query', 'response', 'response_time', 'created_at')
            ->get();

        $csv = "User,Question,Response,Response Time (ms),Date\n";
        foreach ($queries as $query) {
            $csv .= "{$query->user->name},\"{$query->query}\",\"{$query->response}\"," . ($query->response_time ?? 'N/A') . ",{$query->created_at}\n";
        }

        return response()->streamDownload(function () use ($csv) {
            echo $csv;
        }, 'ai_queries_export.csv');
    }
}
