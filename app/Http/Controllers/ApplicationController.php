<?php

namespace App\Http\Controllers;

use App\Models\Job;
use App\Models\JobApplication;
use Illuminate\Http\Request;

class ApplicationController extends Controller
{
    public function index(Request $request)
    {
        $companyProfile = $request->user()->companyProfile;

        if (!$companyProfile) {
            abort(403);
        }

        $applications = JobApplication::query()
            ->with(['job', 'employeeProfile'])
            ->whereHas('job', function ($query) use ($companyProfile) {
                $query->where('company_profile_id', $companyProfile->id);
            })
            ->latest()
            ->get();

        return view('applications.index', [
            'applications' => $applications,
        ]);
    }

    public function create(Request $request, Job $job)
    {
        if (!$request->user()->employeeProfile) {
            abort(403);
        }

        return view('applications.create', [
            'job' => $job,
        ]);
    }

    public function store(Request $request, Job $job)
    {
        $employeeProfile = $request->user()->employeeProfile;

        if (!$employeeProfile) {
            abort(403);
        }

        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone_number' => ['required', 'string', 'max:30'],
            'message' => ['nullable', 'string'],
            'cv' => ['required', 'file', 'mimes:pdf,doc,docx', 'max:4096'],
        ]);

        $path = $validated['cv']->store('cv', 'public');

        $job->applications()->create([
            'employee_profile_id' => $employeeProfile->id,
            'first_name' => $validated['first_name'],
            'last_name' => $validated['last_name'],
            'email' => $validated['email'],
            'phone_number' => $validated['phone_number'],
            'message' => $validated['message'] ?? null,
            'cv_path' => $path,
            'status' => 'submitted',
        ]);

        return redirect()->route('home')
            ->with('status', 'Application sent successfully.');
    }
}
