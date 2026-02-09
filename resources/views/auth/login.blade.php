@extends('layouts.app')

@section('content')
    <div class="mx-auto max-w-lg">
        <h1 class="text-3xl font-semibold text-slate-900 {{ auth()->check() && auth()->user()->theme === 'dark' ? 'text-white' : '' }}">Welcome back</h1>
        <p class="mt-2 text-sm text-slate-500 {{ auth()->check() && auth()->user()->theme === 'dark' ? 'text-slate-300' : '' }}">Sign in to continue.</p>

        <form class="mt-6 space-y-4" method="POST" action="{{ route('login') }}">
            @csrf
            <div class="card {{ auth()->check() && auth()->user()->theme === 'dark' ? 'card-dark' : '' }}">
                <label class="text-sm font-semibold">Email</label>
                <input class="input mt-2" type="email" name="email" value="{{ old('email') }}" />
                @error('email')<p class="mt-2 text-xs text-rose-600">{{ $message }}</p>@enderror

                <label class="mt-4 text-sm font-semibold">Password</label>
                <input class="input mt-2" type="password" name="password" />
                @error('password')<p class="mt-2 text-xs text-rose-600">{{ $message }}</p>@enderror

                <label class="mt-4 flex items-center gap-2 text-sm text-slate-600 {{ auth()->check() && auth()->user()->theme === 'dark' ? 'text-slate-300' : '' }}">
                    <input type="checkbox" name="remember" value="1">
                    Remember me
                </label>

                <div class="mt-4 flex items-center justify-between">
                    <a class="text-sm text-brand-600 hover:text-brand-700" href="{{ route('password.request') }}">Forgot password?</a>
                    <button class="btn-primary" type="submit">Login</button>
                </div>
            </div>
        </form>
    </div>
@endsection
