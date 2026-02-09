@extends('layouts.app')

@section('content')
    <div class="grid gap-6 lg:grid-cols-[1.2fr_0.8fr]">
        <div class="card {{ auth()->user()->theme === 'dark' ? 'card-dark' : '' }}">
            <h1 class="text-2xl font-semibold text-slate-900 {{ auth()->user()->theme === 'dark' ? 'text-white' : '' }}">Apply for {{ $job->job_name }}</h1>
            <p class="mt-2 text-sm text-slate-500 {{ auth()->user()->theme === 'dark' ? 'text-slate-300' : '' }}">
                {{ $job->companyProfile?->company_name }} · {{ $job->job_type }} · {{ $job->modality }}
            </p>
            <div class="mt-4 text-sm text-slate-600 {{ auth()->user()->theme === 'dark' ? 'text-slate-300' : '' }}">
                {{ $job->description ?? 'Company HR will review your application details.' }}
            </div>
        </div>

        <div class="card {{ auth()->user()->theme === 'dark' ? 'card-dark' : '' }}">
            <h2 class="text-lg font-semibold">Application form</h2>
            <form class="mt-4 space-y-4" method="POST" action="{{ route('jobs.apply.store', $job) }}" enctype="multipart/form-data">
                @csrf
                <div class="grid gap-4 md:grid-cols-2">
                    <div>
                        <label class="text-sm font-semibold">First name</label>
                        <input class="input mt-2" name="first_name" value="{{ old('first_name', auth()->user()->employeeProfile?->first_name) }}" />
                        @error('first_name')<p class="mt-2 text-xs text-rose-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="text-sm font-semibold">Last name</label>
                        <input class="input mt-2" name="last_name" value="{{ old('last_name', auth()->user()->employeeProfile?->last_name) }}" />
                        @error('last_name')<p class="mt-2 text-xs text-rose-600">{{ $message }}</p>@enderror
                    </div>
                </div>
                <div>
                    <label class="text-sm font-semibold">Email</label>
                    <input class="input mt-2" type="email" name="email" value="{{ old('email', auth()->user()->employeeProfile?->personal_email) }}" />
                    @error('email')<p class="mt-2 text-xs text-rose-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="text-sm font-semibold">Phone number</label>
                    <input class="input mt-2" name="phone_number" value="{{ old('phone_number', auth()->user()->employeeProfile?->mobile_number) }}" />
                    @error('phone_number')<p class="mt-2 text-xs text-rose-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="text-sm font-semibold">Cover note</label>
                    <textarea class="input mt-2 h-28" name="message">{{ old('message') }}</textarea>
                </div>
                <div>
                    <label class="text-sm font-semibold">Upload CV (PDF/DOC)</label>
                    <input class="input mt-2" type="file" name="cv" />
                    @error('cv')<p class="mt-2 text-xs text-rose-600">{{ $message }}</p>@enderror
                </div>
                <button class="btn-primary" type="submit">Submit application</button>
            </form>
        </div>
    </div>
@endsection
