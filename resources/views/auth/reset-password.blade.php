@extends('layouts.app')

@section('content')
    <div class="mx-auto max-w-lg">
        <h1 class="text-3xl font-semibold text-slate-900 {{ auth()->check() && auth()->user()->theme === 'dark' ? 'text-white' : '' }}">Choose a new password</h1>

        <form class="mt-6 space-y-4" method="POST" action="{{ route('password.store') }}">
            @csrf
            <input type="hidden" name="token" value="{{ $request->route('token') }}">

            <div class="card {{ auth()->check() && auth()->user()->theme === 'dark' ? 'card-dark' : '' }}">
                <label class="text-sm font-semibold">Email</label>
                <input class="input mt-2" type="email" name="email" value="{{ old('email', $request->email) }}" />
                @error('email')<p class="mt-2 text-xs text-rose-600">{{ $message }}</p>@enderror

                <label class="mt-4 text-sm font-semibold">Password</label>
                <input class="input mt-2" type="password" name="password" />
                @error('password')<p class="mt-2 text-xs text-rose-600">{{ $message }}</p>@enderror

                <label class="mt-4 text-sm font-semibold">Confirm password</label>
                <input class="input mt-2" type="password" name="password_confirmation" />

                <button class="btn-primary mt-4" type="submit">Update password</button>
            </div>
        </form>
    </div>
@endsection
