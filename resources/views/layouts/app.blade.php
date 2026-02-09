<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Company Advertisement System</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen {{ auth()->check() && auth()->user()->theme === 'dark' ? 'theme-dark' : '' }}">
    <div class="bg-gradient-to-br from-brand-50 via-white to-slate-50 {{ auth()->check() && auth()->user()->theme === 'dark' ? 'from-slate-950 via-slate-950 to-slate-900' : '' }}">
        <header class="border-b border-slate-200/60 {{ auth()->check() && auth()->user()->theme === 'dark' ? 'border-slate-800' : '' }}">
            <div class="mx-auto flex max-w-6xl items-center justify-between px-6 py-4">
                <a href="{{ route('home') }}" class="text-lg font-semibold tracking-tight text-slate-900 {{ auth()->check() && auth()->user()->theme === 'dark' ? 'text-white' : '' }}">
                    Company Advertisement System
                </a>
                <nav class="flex items-center gap-3 text-sm">
                    <a class="text-slate-600 hover:text-slate-900 {{ auth()->check() && auth()->user()->theme === 'dark' ? 'text-slate-300 hover:text-white' : '' }}" href="{{ route('home') }}">Jobs</a>
                    @auth
                        @if(auth()->user()->isCompanyHr())
                            <a class="text-slate-600 hover:text-slate-900 {{ auth()->user()->theme === 'dark' ? 'text-slate-300 hover:text-white' : '' }}" href="{{ route('company.jobs.index') }}">My Jobs</a>
                            <a class="text-slate-600 hover:text-slate-900 {{ auth()->user()->theme === 'dark' ? 'text-slate-300 hover:text-white' : '' }}" href="{{ route('company.advertisements.index') }}">Advertisements</a>
                            <a class="text-slate-600 hover:text-slate-900 {{ auth()->user()->theme === 'dark' ? 'text-slate-300 hover:text-white' : '' }}" href="{{ route('company.applications.index') }}">Applications</a>
                        @else
                            <a class="text-slate-600 hover:text-slate-900 {{ auth()->user()->theme === 'dark' ? 'text-slate-300 hover:text-white' : '' }}" href="{{ route('profile.show') }}">Profile</a>
                        @endif
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="btn-secondary">Logout</button>
                        </form>
                    @else
                        <a class="btn-secondary" href="{{ route('login') }}">Login</a>
                        <a class="btn-primary" href="{{ route('register') }}">Register</a>
                    @endauth
                </nav>
            </div>
        </header>

        @if(session('status'))
            <div class="mx-auto max-w-6xl px-6 pt-6">
                <div class="rounded-2xl bg-emerald-100 px-4 py-3 text-sm text-emerald-800">
                    {{ session('status') }}
                </div>
            </div>
        @endif

        @if($errors->any())
            <div class="mx-auto max-w-6xl px-6 pt-6">
                <div class="rounded-2xl bg-rose-100 px-4 py-3 text-sm text-rose-800">
                    {{ $errors->first() }}
                </div>
            </div>
        @endif

        <main class="mx-auto max-w-6xl px-6 py-10">
            @yield('content')
        </main>
    </div>
</body>
</html>
