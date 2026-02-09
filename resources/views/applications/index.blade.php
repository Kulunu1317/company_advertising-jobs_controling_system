@extends('layouts.app')

@section('content')
    <h1 class="text-3xl font-semibold text-slate-900 {{ auth()->user()->theme === 'dark' ? 'text-white' : '' }}">Job applications</h1>

    <div class="mt-6 grid gap-4">
        @forelse($applications as $application)
            <div class="card {{ auth()->user()->theme === 'dark' ? 'card-dark' : '' }}">
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <h3 class="text-lg font-semibold text-slate-900 {{ auth()->user()->theme === 'dark' ? 'text-white' : '' }}">
                            {{ $application->first_name }} {{ $application->last_name }}
                        </h3>
                        <p class="text-sm text-slate-500 {{ auth()->user()->theme === 'dark' ? 'text-slate-300' : '' }}">
                            Applied for {{ $application->job?->job_name }} · {{ $application->created_at->format('M d, Y') }}
                        </p>
                        <p class="mt-2 text-sm text-slate-600 {{ auth()->user()->theme === 'dark' ? 'text-slate-300' : '' }}">
                            {{ $application->email }} · {{ $application->phone_number }}
                        </p>
                    </div>
                    <div class="flex items-center gap-3">
                        <a class="btn-secondary" href="{{ asset('storage/'.$application->cv_path) }}" target="_blank">View CV</a>
                    </div>
                </div>
                @if($application->message)
                    <div class="mt-3 text-sm text-slate-600 {{ auth()->user()->theme === 'dark' ? 'text-slate-300' : '' }}">
                        {{ $application->message }}
                    </div>
                @endif
            </div>
        @empty
            <div class="rounded-2xl border border-dashed border-slate-300 px-6 py-8 text-sm text-slate-500">
                No applications yet.
            </div>
        @endforelse
    </div>
@endsection
