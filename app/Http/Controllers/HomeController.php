<?php

namespace App\Http\Controllers;

use App\Models\Advertisement;
use App\Models\Job;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->string('search')->toString();
        $jobType = $request->string('job_type')->toString();
        $modality = $request->string('modality')->toString();
        $country = $request->string('country')->toString();

        $jobs = Job::query()
            ->with('companyProfile')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('job_name', 'like', "%{$search}%")
                        ->orWhereHas('companyProfile', function ($companyQuery) use ($search) {
                            $companyQuery->where('company_name', 'like', "%{$search}%");
                        });
                });
            })
            ->when($jobType !== '', fn ($query) => $query->where('job_type', $jobType))
            ->when($modality !== '', fn ($query) => $query->where('modality', $modality))
            ->when($country !== '', fn ($query) => $query->where('country', $country))
            ->where('is_active', true)
            ->latest('posted_at')
            ->paginate(10)
            ->withQueryString();

        $advertisements = Advertisement::query()
            ->with('companyProfile')
            ->where('is_active', true)
            ->latest()
            ->get();

        return view('home', [
            'jobs' => $jobs,
            'advertisements' => $advertisements,
            'filters' => [
                'search' => $search,
                'job_type' => $jobType,
                'modality' => $modality,
                'country' => $country,
            ],
        ]);
    }
}
