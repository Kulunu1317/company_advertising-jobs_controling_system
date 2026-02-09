<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\CompanyProfile;
use App\Models\EmployeeProfile;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class RegisteredUserController extends Controller
{
    public function create()
    {
        return view('auth.register');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'role' => ['required', Rule::in([User::ROLE_COMPANY_HR, User::ROLE_EMPLOYEE])],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Password::defaults()],
            'agree' => ['accepted'],
            'company_name' => ['exclude_unless:role,'.User::ROLE_COMPANY_HR, 'required', 'string', 'max:255'],
            'company_logo' => ['exclude_unless:role,'.User::ROLE_COMPANY_HR, 'nullable', 'image', 'max:4096'],
            'company_type' => ['exclude_unless:role,'.User::ROLE_COMPANY_HR, 'required', Rule::in(['Business', 'IT', 'Management', 'Other'])],
            'company_email' => ['exclude_unless:role,'.User::ROLE_COMPANY_HR, 'required', 'email', 'max:255', 'unique:company_profiles,company_email'],
            'company_location' => ['exclude_unless:role,'.User::ROLE_COMPANY_HR, 'required', 'string', 'max:255'],
            'company_country' => ['exclude_unless:role,'.User::ROLE_COMPANY_HR, 'required', 'string', 'max:100'],
            'first_name' => ['exclude_unless:role,'.User::ROLE_EMPLOYEE, 'required', 'string', 'max:255'],
            'last_name' => ['exclude_unless:role,'.User::ROLE_EMPLOYEE, 'required', 'string', 'max:255'],
            'employee_photo' => ['exclude_unless:role,'.User::ROLE_EMPLOYEE, 'nullable', 'image', 'max:4096'],
            'birthday' => ['exclude_unless:role,'.User::ROLE_EMPLOYEE, 'nullable', 'date'],
            'personal_email' => ['exclude_unless:role,'.User::ROLE_EMPLOYEE, 'required', 'email', 'max:255', 'unique:employee_profiles,personal_email'],
            'mobile_number' => ['exclude_unless:role,'.User::ROLE_EMPLOYEE, 'required', 'string', 'max:30'],
        ]);

        $user = DB::transaction(function () use ($validated, $request) {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => $validated['role'],
                'theme' => 'light',
            ]);

            if ($validated['role'] === User::ROLE_COMPANY_HR) {
                $logoPath = null;
                if ($request->hasFile('company_logo')) {
                    $logoPath = $request->file('company_logo')->store('company-logos', 'public');
                }

                CompanyProfile::create([
                    'user_id' => $user->id,
                    'company_name' => $validated['company_name'],
                    'company_logo_path' => $logoPath,
                    'company_type' => $validated['company_type'],
                    'company_email' => $validated['company_email'],
                    'company_location' => $validated['company_location'],
                    'country' => $validated['company_country'],
                ]);
            }

            if ($validated['role'] === User::ROLE_EMPLOYEE) {
                $photoPath = null;
                if ($request->hasFile('employee_photo')) {
                    $photoPath = $request->file('employee_photo')->store('employee-photos', 'public');
                }

                EmployeeProfile::create([
                    'user_id' => $user->id,
                    'first_name' => $validated['first_name'],
                    'last_name' => $validated['last_name'],
                    'photo_path' => $photoPath,
                    'birthday' => $validated['birthday'] ?? null,
                    'personal_email' => $validated['personal_email'],
                    'mobile_number' => $validated['mobile_number'],
                ]);
            }

            return $user;
        });

        event(new Registered($user));
        Auth::login($user);

        return redirect()->route('home');
    }
}
