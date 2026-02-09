@extends('layouts.app')

@section('content')
    <div class="mx-auto max-w-3xl">
        <h1 class="text-3xl font-semibold text-slate-900 {{ auth()->user()->theme === 'dark' ? 'text-white' : '' }}">Edit job</h1>

        <form class="mt-6 space-y-4" method="POST" action="{{ route('company.jobs.update', $job) }}">
            @csrf
            @method('PUT')
            <div class="card {{ auth()->user()->theme === 'dark' ? 'card-dark' : '' }}">
                <div class="grid gap-4 md:grid-cols-2">
                    <div>
                        <label class="text-sm font-semibold">Job name</label>
                        <input class="input mt-2" name="job_name" value="{{ old('job_name', $job->job_name) }}" />
                        @error('job_name')<p class="mt-2 text-xs text-rose-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="text-sm font-semibold">Job type</label>
                        <select class="select mt-2" name="job_type">
                            <option value="">Select type</option>
                            @foreach(['Full time','Contract','Internship','Part time','General','Casual'] as $type)
                                <option value="{{ $type }}" @selected(old('job_type', $job->job_type) === $type)>{{ $type }}</option>
                            @endforeach
                        </select>
                        @error('job_type')<p class="mt-2 text-xs text-rose-600">{{ $message }}</p>@enderror
                    </div>
                </div>
                <div class="mt-4 grid gap-4 md:grid-cols-2">
                    <div>
                        <label class="text-sm font-semibold">Modality</label>
                        <select class="select mt-2" name="modality">
                            <option value="">Select modality</option>
                            @foreach(['In office','Remote'] as $mode)
                                <option value="{{ $mode }}" @selected(old('modality', $job->modality) === $mode)>{{ $mode }}</option>
                            @endforeach
                        </select>
                        @error('modality')<p class="mt-2 text-xs text-rose-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="text-sm font-semibold">Country</label>
                        <input class="input mt-2" name="country" value="{{ old('country', $job->country) }}" />
                        @error('country')<p class="mt-2 text-xs text-rose-600">{{ $message }}</p>@enderror
                    </div>
                </div>
                <div class="mt-4 grid gap-4 md:grid-cols-2">
                    <div>
                        <label class="text-sm font-semibold">Salary</label>
                        <input class="input mt-2" name="salary" value="{{ old('salary', $job->salary) }}" />
                        @error('salary')<p class="mt-2 text-xs text-rose-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="text-sm font-semibold">Posted date</label>
                        <input class="input mt-2" type="date" name="posted_at" value="{{ old('posted_at', $job->posted_at?->format('Y-m-d')) }}" />
                        @error('posted_at')<p class="mt-2 text-xs text-rose-600">{{ $message }}</p>@enderror
                    </div>
                </div>
                <div class="mt-4">
                    <label class="text-sm font-semibold">Job description</label>
                    <textarea class="input mt-2 h-32" name="description">{{ old('description', $job->description) }}</textarea>
                </div>
            </div>

            <button class="btn-primary" type="submit">Save changes</button>
        </form>
    </div>
@endsection
