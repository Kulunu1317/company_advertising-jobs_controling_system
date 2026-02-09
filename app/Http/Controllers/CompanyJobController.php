<?php

namespace App\Http\Controllers;

use App\Models\Job;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Validation\Rule;

class CompanyJobController extends Controller
{
    public function index(Request $request)
    {
        $companyProfile = $request->user()->companyProfile;

        if (!$companyProfile) {
            abort(403);
        }

        $jobs = $companyProfile->jobs()->latest()->get();

        return view('jobs.index', [
            'jobs' => $jobs,
            'companyProfile' => $companyProfile,
        ]);
    }

    public function create(Request $request)
    {
        if (!$request->user()->companyProfile) {
            abort(403);
        }

        return view('jobs.create');
    }

    public function store(Request $request)
    {
        $companyProfile = $request->user()->companyProfile;

        if (!$companyProfile) {
            abort(403);
        }

        $validated = $request->validate([
            'job_name' => ['required', 'string', 'max:255'],
            'job_type' => ['required', Rule::in(['Full time', 'Contract', 'Internship', 'Part time', 'General', 'Casual'])],
            'modality' => ['required', Rule::in(['In office', 'Remote'])],
            'country' => ['required', 'string', 'max:100'],
            'salary' => ['required', 'string', 'max:50'],
            'posted_at' => ['required', 'date'],
            'description' => ['nullable', 'string'],
        ]);

        $limitKey = 'company:'.$companyProfile->id.':job_post_count';
        $limitWindow = now()->addMinutes(20);
        $currentCount = Cache::get($limitKey, 0);

        if ($currentCount >= 5) {
            return back()
                ->withErrors(['job_limit' => 'You cannot post more than 5 jobs within 20 minutes.'])
                ->withInput();
        }

        Cache::add($limitKey, 0, $limitWindow);
        Cache::increment($limitKey);

        $companyProfile->jobs()->create($validated);

        return redirect()->route('company.jobs.index')
            ->with('status', 'Job posted successfully.');
    }

    public function edit(Request $request, Job $job)
    {
        $companyProfile = $request->user()->companyProfile;

        if (!$companyProfile || $job->company_profile_id !== $companyProfile->id) {
            abort(403);
        }

        return view('jobs.edit', ['job' => $job]);
    }

    public function update(Request $request, Job $job)
    {
        $companyProfile = $request->user()->companyProfile;

        if (!$companyProfile || $job->company_profile_id !== $companyProfile->id) {
            abort(403);
        }

        $validated = $request->validate([
            'job_name' => ['required', 'string', 'max:255'],
            'job_type' => ['required', Rule::in(['Full time', 'Contract', 'Internship', 'Part time', 'General', 'Casual'])],
            'modality' => ['required', Rule::in(['In office', 'Remote'])],
            'country' => ['required', 'string', 'max:100'],
            'salary' => ['required', 'string', 'max:50'],
            'posted_at' => ['required', 'date'],
            'description' => ['nullable', 'string'],
        ]);

        $job->update($validated);

        return redirect()->route('company.jobs.index')
            ->with('status', 'Job updated successfully.');
    }

    public function destroy(Request $request, Job $job)
    {
        $companyProfile = $request->user()->companyProfile;

        if (!$companyProfile || $job->company_profile_id !== $companyProfile->id) {
            abort(403);
        }

        $job->delete();

        return redirect()->route('company.jobs.index')
            ->with('status', 'Job removed successfully.');
    }
}
