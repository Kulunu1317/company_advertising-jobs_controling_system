@extends('layouts.app')

@section('content')
    <div class="mx-auto max-w-3xl">
        <h1 class="text-3xl font-semibold text-slate-900 {{ auth()->check() && auth()->user()->theme === 'dark' ? 'text-white' : '' }}">Create account</h1>
        <p class="mt-2 text-sm text-slate-500 {{ auth()->check() && auth()->user()->theme === 'dark' ? 'text-slate-300' : '' }}">
            Choose a role to personalize your registration.
        </p>

        <form class="mt-6 space-y-6" method="POST" action="{{ route('register') }}" enctype="multipart/form-data">
            @csrf

            <div class="card {{ auth()->check() && auth()->user()->theme === 'dark' ? 'card-dark' : '' }}">
                <label class="text-sm font-semibold text-slate-700 {{ auth()->check() && auth()->user()->theme === 'dark' ? 'text-slate-200' : '' }}">Register as</label>
                <div class="mt-3 flex flex-wrap gap-4">
                    <label class="flex items-center gap-2 text-sm text-slate-600 {{ auth()->check() && auth()->user()->theme === 'dark' ? 'text-slate-300' : '' }}">
                        <input type="radio" name="role" value="company_hr" {{ old('role') === 'company_hr' ? 'checked' : '' }}>
                        Company HR
                    </label>
                    <label class="flex items-center gap-2 text-sm text-slate-600 {{ auth()->check() && auth()->user()->theme === 'dark' ? 'text-slate-300' : '' }}">
                        <input type="radio" name="role" value="employee" {{ old('role') === 'employee' ? 'checked' : '' }}>
                        Employee
                    </label>
                </div>
                @error('role')<p class="mt-2 text-xs text-rose-600">{{ $message }}</p>@enderror
            </div>

            <div class="card {{ auth()->check() && auth()->user()->theme === 'dark' ? 'card-dark' : '' }}">
                <div class="grid gap-4 md:grid-cols-2">
                    <div>
                        <label class="text-sm font-semibold">Full name</label>
                        <input class="input mt-2" name="name" value="{{ old('name') }}" />
                        @error('name')<p class="mt-2 text-xs text-rose-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="text-sm font-semibold">Email</label>
                        <input class="input mt-2" type="email" name="email" value="{{ old('email') }}" />
                        @error('email')<p class="mt-2 text-xs text-rose-600">{{ $message }}</p>@enderror
                    </div>
                </div>
                <div class="mt-4 grid gap-4 md:grid-cols-2">
                    <div>
                        <label class="text-sm font-semibold">Password</label>
                        <input class="input mt-2" type="password" name="password" />
                        @error('password')<p class="mt-2 text-xs text-rose-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="text-sm font-semibold">Confirm password</label>
                        <input class="input mt-2" type="password" name="password_confirmation" />
                    </div>
                </div>
            </div>

            <div class="card {{ auth()->check() && auth()->user()->theme === 'dark' ? 'card-dark' : '' }}" data-role-section="company_hr">
                <h2 class="text-lg font-semibold">Company details</h2>
                <div class="mt-4 grid gap-4 md:grid-cols-2">
                    <div>
                        <label class="text-sm font-semibold">Company name</label>
                        <input class="input mt-2" name="company_name" value="{{ old('company_name') }}" />
                        @error('company_name')<p class="mt-2 text-xs text-rose-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="text-sm font-semibold">Company email</label>
                        <input class="input mt-2" type="email" name="company_email" value="{{ old('company_email') }}" />
                        @error('company_email')<p class="mt-2 text-xs text-rose-600">{{ $message }}</p>@enderror
                    </div>
                </div>
                <div class="mt-4 grid gap-4 md:grid-cols-2">
                    <div>
                        <label class="text-sm font-semibold">Company type</label>
                        <select class="select mt-2" name="company_type">
                            <option value="">Select type</option>
                            @foreach(['Business','IT','Management','Other'] as $type)
                                <option value="{{ $type }}" @selected(old('company_type') === $type)>{{ $type }}</option>
                            @endforeach
                        </select>
                        @error('company_type')<p class="mt-2 text-xs text-rose-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="text-sm font-semibold">Company logo</label>
                        <input class="input mt-2" type="file" name="company_logo" />
                        @error('company_logo')<p class="mt-2 text-xs text-rose-600">{{ $message }}</p>@enderror
                    </div>
                </div>
                <div class="mt-4 grid gap-4 md:grid-cols-2">
                    <div>
                        <label class="text-sm font-semibold">Location</label>
                        <input class="input mt-2" name="company_location" value="{{ old('company_location') }}" />
                        @error('company_location')<p class="mt-2 text-xs text-rose-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="text-sm font-semibold">Country</label>
                        <input class="input mt-2" name="company_country" value="{{ old('company_country') }}" />
                        @error('company_country')<p class="mt-2 text-xs text-rose-600">{{ $message }}</p>@enderror
                    </div>
                </div>
            </div>

            <div class="card {{ auth()->check() && auth()->user()->theme === 'dark' ? 'card-dark' : '' }}" data-role-section="employee">
                <h2 class="text-lg font-semibold">Employee details</h2>
                <div class="mt-4 grid gap-4 md:grid-cols-2">
                    <div>
                        <label class="text-sm font-semibold">First name</label>
                        <input class="input mt-2" name="first_name" value="{{ old('first_name') }}" />
                        @error('first_name')<p class="mt-2 text-xs text-rose-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="text-sm font-semibold">Last name</label>
                        <input class="input mt-2" name="last_name" value="{{ old('last_name') }}" />
                        @error('last_name')<p class="mt-2 text-xs text-rose-600">{{ $message }}</p>@enderror
                    </div>
                </div>
                <div class="mt-4 grid gap-4 md:grid-cols-2">
                    <div>
                        <label class="text-sm font-semibold">Personal email</label>
                        <input class="input mt-2" type="email" name="personal_email" value="{{ old('personal_email') }}" />
                        @error('personal_email')<p class="mt-2 text-xs text-rose-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="text-sm font-semibold">Mobile number</label>
                        <input class="input mt-2" name="mobile_number" value="{{ old('mobile_number') }}" />
                        @error('mobile_number')<p class="mt-2 text-xs text-rose-600">{{ $message }}</p>@enderror
                    </div>
                </div>
                <div class="mt-4 grid gap-4 md:grid-cols-2">
                    <div>
                        <label class="text-sm font-semibold">Birthday</label>
                        <input class="input mt-2" type="date" name="birthday" value="{{ old('birthday') }}" />
                        @error('birthday')<p class="mt-2 text-xs text-rose-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="text-sm font-semibold">Employee photo</label>
                        <input class="input mt-2" type="file" name="employee_photo" />
                        @error('employee_photo')<p class="mt-2 text-xs text-rose-600">{{ $message }}</p>@enderror
                    </div>
                </div>
            </div>

            <div class="card {{ auth()->check() && auth()->user()->theme === 'dark' ? 'card-dark' : '' }}">
                <label class="flex items-center gap-2 text-sm text-slate-600 {{ auth()->check() && auth()->user()->theme === 'dark' ? 'text-slate-300' : '' }}">
                    <input type="checkbox" name="agree" value="1" {{ old('agree') ? 'checked' : '' }}>
                    I agree and continue
                </label>
                @error('agree')<p class="mt-2 text-xs text-rose-600">{{ $message }}</p>@enderror
            </div>

            <button class="btn-primary" type="submit">Create account</button>
        </form>
    </div>

    <script>
        const roleInputs = document.querySelectorAll('input[name="role"]');
        const sections = document.querySelectorAll('[data-role-section]');

        function toggleSections() {
            const selected = document.querySelector('input[name="role"]:checked');
            sections.forEach((section) => {
                section.style.display = selected && section.dataset.roleSection === selected.value ? 'block' : 'none';
            });
        }

        roleInputs.forEach((input) => input.addEventListener('change', toggleSections));
        toggleSections();
    </script>
@endsection
