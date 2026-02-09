@extends('layouts.app')

@section('content')
    <div class="flex items-center justify-between">
        <h1 class="text-3xl font-semibold text-slate-900 {{ auth()->user()->theme === 'dark' ? 'text-white' : '' }}">My jobs</h1>
        <a class="btn-primary" href="{{ route('company.jobs.create') }}">+ Post a job</a>
    </div>

    <div class="mt-6 grid gap-4">
        @forelse($jobs as $job)
            <div class="card {{ auth()->user()->theme === 'dark' ? 'card-dark' : '' }}">
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <h3 class="text-lg font-semibold text-slate-900 {{ auth()->user()->theme === 'dark' ? 'text-white' : '' }}">{{ $job->job_name }}</h3>
                        <p class="text-sm text-slate-500 {{ auth()->user()->theme === 'dark' ? 'text-slate-300' : '' }}">
                            {{ $job->job_type }} · {{ $job->modality }} · {{ $job->country }}
                        </p>
                    </div>
                    <div class="flex items-center gap-3">
                        <a class="btn-secondary" href="{{ route('company.jobs.edit', $job) }}">Edit</a>
                        <form method="POST" action="{{ route('company.jobs.destroy', $job) }}">
                            @csrf
                            @method('DELETE')
                            <button class="btn-danger" type="submit">Remove</button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="rounded-2xl border border-dashed border-slate-300 px-6 py-8 text-sm text-slate-500">
                No jobs posted yet.
            </div>
        @endforelse
    </div>
@endsection
