@extends('layouts.app')

@section('content')
    <div class="mx-auto max-w-4xl space-y-6">
        <h1 class="text-3xl font-semibold text-slate-900 {{ auth()->user()->theme === 'dark' ? 'text-white' : '' }}">Profile</h1>

        <div class="card {{ auth()->user()->theme === 'dark' ? 'card-dark' : '' }}">
            <h2 class="text-lg font-semibold">Theme</h2>
            <form class="mt-4 flex items-center gap-4" method="POST" action="{{ route('profile.theme') }}">
                @csrf
                @method('PUT')
                <select class="select" name="theme">
                    <option value="light" @selected($user->theme === 'light')>Light</option>
                    <option value="dark" @selected($user->theme === 'dark')>Dark</option>
                </select>
                <button class="btn-primary" type="submit">Save theme</button>
            </form>
        </div>

        <div class="card {{ auth()->user()->theme === 'dark' ? 'card-dark' : '' }}">
            <h2 class="text-lg font-semibold">Account</h2>
            <p class="mt-2 text-sm text-slate-600 {{ auth()->user()->theme === 'dark' ? 'text-slate-300' : '' }}">{{ $user->name }} · {{ $user->email }}</p>
        </div>

        @if($user->isCompanyHr())
            <div class="card {{ auth()->user()->theme === 'dark' ? 'card-dark' : '' }}">
                <h2 class="text-lg font-semibold">Company profile</h2>
                <p class="mt-2 text-sm text-slate-600 {{ auth()->user()->theme === 'dark' ? 'text-slate-300' : '' }}">
                    {{ $user->companyProfile?->company_name }} · {{ $user->companyProfile?->company_type }}
                </p>
                <p class="mt-2 text-sm text-slate-600 {{ auth()->user()->theme === 'dark' ? 'text-slate-300' : '' }}">
                    {{ $user->companyProfile?->company_email }} · {{ $user->companyProfile?->company_location }} · {{ $user->companyProfile?->country }}
                </p>
            </div>
        @endif

        @if($user->isEmployee())
            <div class="card {{ auth()->user()->theme === 'dark' ? 'card-dark' : '' }}">
                <h2 class="text-lg font-semibold">Employee profile</h2>
                <p class="mt-2 text-sm text-slate-600 {{ auth()->user()->theme === 'dark' ? 'text-slate-300' : '' }}">
                    {{ $user->employeeProfile?->first_name }} {{ $user->employeeProfile?->last_name }}
                </p>
                <p class="mt-2 text-sm text-slate-600 {{ auth()->user()->theme === 'dark' ? 'text-slate-300' : '' }}">
                    {{ $user->employeeProfile?->personal_email }} · {{ $user->employeeProfile?->mobile_number }}
                </p>
            </div>
        @endif
    </div>
@endsection
