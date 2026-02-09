@extends('layouts.app')

@section('content')
    <section class="grid gap-8 lg:grid-cols-[1.1fr_0.9fr]">
        <div class="space-y-6">
            <h1 class="text-4xl font-semibold text-slate-900 {{ auth()->check() && auth()->user()->theme === 'dark' ? 'text-white' : '' }}">
                Find work, post opportunity, grow together.
            </h1>
            <p class="text-lg text-slate-600 {{ auth()->check() && auth()->user()->theme === 'dark' ? 'text-slate-300' : '' }}">
                Company Advertisement System connects verified company HR teams with top talent. Search by job type, modality, and country.
            </p>
            <form class="grid gap-3 rounded-3xl bg-white p-6 shadow-sm {{ auth()->check() && auth()->user()->theme === 'dark' ? 'bg-slate-900 border border-slate-800 shadow-none' : '' }}" method="GET" action="{{ route('home') }}">
                <div class="grid gap-3 md:grid-cols-2">
                    <input class="input" name="search" placeholder="Search job or company" value="{{ $filters['search'] }}" />
                    <select class="select" name="job_type">
                        <option value="">Job type</option>
                        @foreach(['Full time','Contract','Internship','Part time','General','Casual'] as $type)
                            <option value="{{ $type }}" @selected($filters['job_type'] === $type)>{{ $type }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="grid gap-3 md:grid-cols-2">
                    <select class="select" name="modality">
                        <option value="">Modality</option>
                        @foreach(['In office','Remote'] as $mode)
                            <option value="{{ $mode }}" @selected($filters['modality'] === $mode)>{{ $mode }}</option>
                        @endforeach
                    </select>
                    <input class="input" name="country" placeholder="Country" value="{{ $filters['country'] }}" />
                </div>
                <div class="flex flex-wrap items-center gap-3">
                    <button class="btn-primary" type="submit">Search jobs</button>
                    <a class="btn-secondary" href="{{ route('home') }}">Reset</a>
                </div>
            </form>
        </div>
        <div class="space-y-4">
            <div class="rounded-3xl bg-gradient-to-br from-brand-500 via-brand-600 to-brand-700 p-6 text-white shadow-lg">
                <h2 class="text-2xl font-semibold">Post a job today</h2>
                <p class="mt-2 text-sm text-brand-100">Company HR can post jobs and run ads that appear as banners.</p>
                @auth
                    @if(auth()->user()->isCompanyHr())
                        <a class="btn-secondary mt-4" href="{{ route('company.jobs.create') }}">+ Post a job</a>
                    @else
                        <a class="btn-secondary mt-4" href="{{ route('profile.show') }}">Update profile</a>
                    @endif
                @else
                    <a class="btn-secondary mt-4" href="{{ route('register') }}">Create account</a>
                @endauth
            </div>
            <div class="rounded-3xl border border-dashed border-brand-300 bg-white p-6 text-sm text-slate-600 {{ auth()->check() && auth()->user()->theme === 'dark' ? 'bg-slate-900 border-slate-700 text-slate-300' : '' }}">
                Use filters to match location, job type, and modality. Employees can apply directly from listings.
            </div>
        </div>
    </section>

    <section class="mt-12">
        <h2 class="text-2xl font-semibold text-slate-900 {{ auth()->check() && auth()->user()->theme === 'dark' ? 'text-white' : '' }}">Advertisement banner</h2>
        <div class="mt-4 flex gap-4 overflow-x-auto pb-2">
            @forelse($advertisements as $advertisement)
                <div class="min-w-[260px] overflow-hidden rounded-3xl bg-white shadow-sm {{ auth()->check() && auth()->user()->theme === 'dark' ? 'bg-slate-900 border border-slate-800 shadow-none' : '' }}">
                    <img class="h-36 w-full object-cover" src="{{ asset('storage/'.$advertisement->image_path) }}" alt="Advertisement">
                    <div class="p-4">
                        <p class="text-sm font-semibold text-slate-700 {{ auth()->check() && auth()->user()->theme === 'dark' ? 'text-slate-200' : '' }}">
                            {{ $advertisement->title ?? $advertisement->companyProfile?->company_name }}
                        </p>
                    </div>
                </div>
            @empty
                <div class="rounded-2xl border border-dashed border-slate-300 px-6 py-8 text-sm text-slate-500">
                    No advertisements yet.
                </div>
            @endforelse
        </div>
    </section>

    <section class="mt-12">
        <div class="flex items-center justify-between">
            <h2 class="text-2xl font-semibold text-slate-900 {{ auth()->check() && auth()->user()->theme === 'dark' ? 'text-white' : '' }}">Latest jobs</h2>
            <span class="badge">{{ $jobs->total() }} open roles</span>
        </div>
        <div class="mt-6 grid gap-6">
            @forelse($jobs as $job)
                <div class="card {{ auth()->check() && auth()->user()->theme === 'dark' ? 'card-dark' : '' }}">
                    <div class="flex flex-wrap items-center justify-between gap-4">
                        <div class="flex items-center gap-4">
                            <div class="h-14 w-14 overflow-hidden rounded-2xl bg-slate-100">
                                @if($job->companyProfile?->company_logo_path)
                                    <img class="h-full w-full object-cover" src="{{ asset('storage/'.$job->companyProfile->company_logo_path) }}" alt="Logo">
                                @endif
                            </div>
                            <div>
                                <h3 class="text-lg font-semibold text-slate-900 {{ auth()->check() && auth()->user()->theme === 'dark' ? 'text-white' : '' }}">{{ $job->job_name }}</h3>
                                <p class="text-sm text-slate-500 {{ auth()->check() && auth()->user()->theme === 'dark' ? 'text-slate-300' : '' }}">
                                    {{ $job->companyProfile?->company_name }}
                                </p>
                            </div>
                        </div>
                        <div class="flex flex-wrap items-center gap-3 text-sm">
                            <span class="badge">{{ $job->job_type }}</span>
                            <span class="badge">{{ $job->modality }}</span>
                            <span class="badge">{{ $job->country }}</span>
                            <span class="text-sm font-semibold text-slate-700 {{ auth()->check() && auth()->user()->theme === 'dark' ? 'text-slate-200' : '' }}">{{ $job->salary }}</span>
                        </div>
                        @auth
                            @if(auth()->user()->isEmployee())
                                <a class="btn-primary" href="{{ route('jobs.apply', $job) }}">Apply</a>
                            @endif
                        @endauth
                    </div>
                </div>
            @empty
                <div class="rounded-2xl border border-dashed border-slate-300 px-6 py-8 text-sm text-slate-500">
                    No jobs found.
                </div>
            @endforelse
        </div>
        <div class="mt-6">
            {{ $jobs->links() }}
        </div>
    </section>
@endsection
