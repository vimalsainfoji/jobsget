<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Job;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ApplicationController extends Controller
{
    /**
     * Store a new job application from a job seeker user.
     */
    public function store(Request $request, Job $job): RedirectResponse
    {
        /** @var User|null $user */
        $user = Auth::user();

        if (! $user || ! $user->isUser()) {
            abort(403, 'Only job seeker users can apply for jobs.');
        }

        $alreadyApplied = $job->applications()
            ->where('user_id', $user->id)
            ->exists();

        if ($alreadyApplied) {
            return back()->with('error', 'You have already applied for this job.');
        }

        $validated = $request->validate([
            'phone' => ['required', 'string', 'max:20'],
            'resume' => ['required', 'file', 'mimes:pdf,doc,docx', 'max:2048'],
            'cover_letter' => ['nullable', 'string', 'max:2000'],
        ]);

        $resumePath = $request->file('resume')->store('resumes', 'public');

        Application::create([
            'job_id' => $job->id,
            'user_id' => $user->id,
            'phone' => $validated['phone'],
            'cover_letter' => $validated['cover_letter'] ?? null,
            'resume' => $resumePath,
        ]);

        return redirect()
            ->route('jobs.show', $job)
            ->with('success', 'Your application has been submitted successfully!');
    }

    /**
     * Show all jobs the authenticated user has applied to.
     */
    public function myApplications(): View
    {
        /** @var User|null $user */
        $user = Auth::user();

        if (! $user || ! $user->isUser()) {
            abort(403, 'Only job seeker users can view applied jobs.');
        }

        $applications = $user
            ->applications()
            ->with('job')
            ->latest()
            ->paginate(10);

        return view('applications.index', [
            'applications' => $applications,
        ]);
    }
}
