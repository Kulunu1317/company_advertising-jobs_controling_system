@extends('layouts.app')

@section('content')
    <div class="mx-auto max-w-lg">
        <h1 class="text-3xl font-semibold text-slate-900 {{ auth()->check() && auth()->user()->theme === 'dark' ? 'text-white' : '' }}">Reset password</h1>
        <p class="mt-2 text-sm text-slate-500 {{ auth()->check() && auth()->user()->theme === 'dark' ? 'text-slate-300' : '' }}">
            Enter your email address to receive a reset link.
        </p>

        <form class="mt-6 space-y-4" method="POST" action="{{ route('password.email') }}">
            @csrf
            <div class="card {{ auth()->check() && auth()->user()->theme === 'dark' ? 'card-dark' : '' }}">
                <label class="text-sm font-semibold">Email</label>
                <input class="input mt-2" type="email" name="email" value="{{ old('email') }}" />
                @error('email')<p class="mt-2 text-xs text-rose-600">{{ $message }}</p>@enderror

                <button class="btn-primary mt-4" type="submit">Send reset link</button>
            </div>
        </form>
    </div>
@endsection
