<?php

namespace App\Http\Controllers;

use App\Models\Job;
use App\Models\SubscriptionPlan;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class JobController extends Controller
{
    /**
     * Display the public/logged-in Indeed-style job board.
     */
    public function index(Request $request): View|JsonResponse
    {
        if ($request->boolean('suggest')) {
            return $this->suggestionsResponse($request);
        }

        $query = Job::query()->latest();

        if ($request->filled('what')) {
            $what = trim($request->string('what')->toString());
            $query->where(function ($q) use ($what) {
                $q->where('title', 'like', "%{$what}%")
                    ->orWhere('company', 'like', "%{$what}%")
                    ->orWhere('location', 'like', "%{$what}%")
                    ->orWhere('job_type', 'like', "%{$what}%")
                    ->orWhere('salary', 'like', "%{$what}%")
                    ->orWhere('description', 'like', "%{$what}%");
            });
        }

        if ($request->filled('where')) {
            $where = trim($request->string('where')->toString());
            $query->where('location', 'like', "%{$where}%");
        }

        if ($request->filled('job_type') && in_array($request->input('job_type'), Job::JOB_TYPES, true)) {
            $query->where('job_type', $request->input('job_type'));
        }

        $hasSearch = $request->filled('what')
            || $request->filled('where')
            || $request->filled('job_type')
            || $request->boolean('browse')
            || $request->filled('page');

        $jobs = $query->paginate(10)->withQueryString();

        $selectedJob = null;
        if ($jobs->isNotEmpty()) {
            $selectedId = $request->integer('selected');
            $selectedJob = $selectedId
                ? ($jobs->getCollection()->firstWhere('id', $selectedId) ?? Job::find($selectedId) ?? $jobs->first())
                : $jobs->first();
        }

        $appliedJobIds = [];
        /** @var User|null $user */
        $user = Auth::user();
        if ($user && $user->isUser()) {
            $appliedJobIds = $user
                ->applications()
                ->pluck('job_id')
                ->all();
        }

        $jobsPayload = $jobs->getCollection()->mapWithKeys(function (Job $job) use ($appliedJobIds) {
            return [
                $job->id => [
                    'id' => $job->id,
                    'title' => $job->title,
                    'company' => $job->company,
                    'location' => $job->location,
                    'job_type' => $job->job_type,
                    'salary' => $job->salary ?: 'Pay information not provided',
                    'salary_badge' => $job->salary,
                    'posted' => $job->created_at->diffForHumans(),
                    'is_new' => $job->created_at->gt(now()->subDays(2)),
                    'short_description' => Str::limit($job->description, 95),
                    'description' => $job->description,
                    'url' => route('jobs.show', $job),
                    'apply_url' => route('jobs.apply.start', $job),
                    'applied' => in_array($job->id, $appliedJobIds, true),
                ],
            ];
        });

        if ($request->boolean('ajax')) {
            return response()->json([
                'jobs' => array_values($jobsPayload->toArray()),
                'has_more' => $jobs->hasMorePages(),
                'next_page' => $jobs->currentPage() + 1,
                'total' => $jobs->total(),
            ]);
        }

        return view('jobs.index', [
            'jobs' => $jobs,
            'jobTypes' => Job::JOB_TYPES,
            'selectedJob' => $selectedJob,
            'appliedJobIds' => $appliedJobIds,
            'jobsPayload' => $jobsPayload,
            'hasSearch' => $hasSearch,
        ]);
    }

    /**
     * Return fast autocomplete suggestions and availability counts for search inputs.
     */
    private function suggestionsResponse(Request $request): JsonResponse
    {
        $field = $request->input('field', 'what');
        $q = trim($request->string('q')->toString());

        if ($field === 'where') {
            $locations = Job::select('location', DB::raw('COUNT(*) as total'))
                ->when($q !== '', fn ($query) => $query->where('location', 'like', "%{$q}%"))
                ->groupBy('location')
                ->orderByDesc('total')
                ->take(8)
                ->get()
                ->map(fn ($row) => [
                    'value' => $row->location,
                    'label' => $row->location,
                    'count' => (int) $row->total,
                    'type' => 'Location',
                ])
                ->values();

            return response()->json([
                'items' => $locations,
                'available' => $locations->isNotEmpty(),
            ]);
        }

        $totalMatches = Job::query()
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('title', 'like', "%{$q}%")
                        ->orWhere('company', 'like', "%{$q}%")
                        ->orWhere('location', 'like', "%{$q}%")
                        ->orWhere('job_type', 'like', "%{$q}%")
                        ->orWhere('salary', 'like', "%{$q}%")
                        ->orWhere('description', 'like', "%{$q}%");
                });
            })
            ->count();

        $titleMatches = Job::select('title', DB::raw('COUNT(*) as total'))
            ->when($q !== '', fn ($query) => $query->where('title', 'like', "%{$q}%"))
            ->groupBy('title')
            ->orderByDesc('total')
            ->take(6)
            ->get()
            ->map(fn ($row) => [
                'value' => $row->title,
                'label' => $row->title,
                'count' => (int) $row->total,
                'type' => 'Title',
            ]);

        $companyMatches = Job::select('company', DB::raw('COUNT(*) as total'))
            ->when($q !== '', fn ($query) => $query->where('company', 'like', "%{$q}%"))
            ->groupBy('company')
            ->orderByDesc('total')
            ->take(3)
            ->get()
            ->map(fn ($row) => [
                'value' => $row->company,
                'label' => $row->company,
                'count' => (int) $row->total,
                'type' => 'Company',
            ]);

        $items = $titleMatches->concat($companyMatches)->values();

        return response()->json([
            'items' => $items,
            'total' => $totalMatches,
            'available' => $totalMatches > 0,
        ]);
    }

    /**
     * Display a single job listing and application section.
     */
    public function show(Job $job): View
    {
        $alreadyApplied = false;
        /** @var User|null $user */
        $user = Auth::user();

        if ($user && $user->isUser()) {
            $alreadyApplied = $job->applications()
                ->where('user_id', $user->id)
                ->exists();
        }

        return view('jobs.show', [
            'job' => $job,
            'alreadyApplied' => $alreadyApplied,
        ]);
    }

    /**
     * Display the Indeed-style Employers / Post a Job landing page.
     */
    public function hire(): View
    {
        $plans = SubscriptionPlan::where('is_active', true)
            ->orderBy('price')
            ->get();

        return view('hire', [
            'plans' => $plans,
        ]);
    }
}
