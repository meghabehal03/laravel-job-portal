<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rules\Password;

class RegistrationController extends Controller
{
    public function employer()
    {
        return view('auth.register', ['role' => 'employer']);
    }

    public function jobseeker()
    {
        return view('auth.register', ['role' => 'jobseeker']);
    }

    public function storeEmployer(Request $request)
    {
        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'name' => ['required', 'string', 'max:255'],
            'gender' => ['nullable', 'in:male,female,other,prefer_not_to_say'],
            'date_of_birth' => ['nullable', 'date', 'before_or_equal:today'],
            'profile_photo' => ['nullable', 'image', 'max:2048'],

            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:30'],
            'linkedin_url' => ['nullable', 'url', 'max:255'],

            'address' => ['nullable', 'string'],
            'city' => ['nullable', 'string', 'max:100'],
            'province' => ['nullable', 'string', 'max:100'],
            'postal_code' => ['nullable', 'string', 'max:20'],

            'professional_summary' => ['nullable', 'string', 'max:5000'],

            'password' => ['required', 'confirmed', Password::min(8)],

            'company_name' => ['required', 'string', 'max:255'],
            'company_email' => ['required', 'email', 'max:255'],
            'company_contact_number' => ['required', 'string', 'max:30'],
            'company_website' => ['nullable', 'url', 'max:255'],
            'company_logo' => ['nullable', 'image', 'max:2048'],
            'company_description' => ['nullable', 'string', 'max:5000'],
            'company_address' => ['nullable', 'string'],
            'company_city' => ['required', 'string', 'max:100'],
            'company_province' => ['required', 'string', 'max:100'],
            'company_postal_code' => ['required', 'string', 'max:20'],
        ]);

        DB::transaction(function () use ($request, $validated) {

            $profilePhoto = $request->file('profile_photo')
                ? $request->file('profile_photo')->store('profile-photos', 'public')
                : null;

            $user = User::create([
                'first_name' => $validated['first_name'],
                'last_name' => $validated['last_name'],
                'name' => $validated['name'],
                'gender' => $validated['gender'] ?? null,
                'date_of_birth' => $validated['date_of_birth'] ?? null,
                'profile_photo' => $profilePhoto,

                'email' => $validated['email'],
                'phone' => $validated['phone'] ?? null,
                'linkedin_url' => $validated['linkedin_url'] ?? null,

                'address' => $validated['address'] ?? null,
                'city' => $validated['city'] ?? null,
                'province' => $validated['province'] ?? null,
                'postal_code' => $validated['postal_code'] ?? null,

                'professional_summary' => $validated['professional_summary'] ?? null,

                'role' => 'employer',
                'is_active' => true,
                'password' => $validated['password'],
            ]);

            $companyLogo = $request->file('company_logo')
                ? $request->file('company_logo')->store('company-logos', 'public')
                : null;

            $user->company()->create([
                'company_name' => $validated['company_name'],
                'email' => $validated['company_email'],
                'contact_number' => $validated['company_contact_number'],
                'website' => $validated['company_website'] ?? null,
                'logo' => $companyLogo,
                'description' => $validated['company_description'] ?? null,
                'address' => $validated['company_address'] ?? null,
                'city' => $validated['company_city'],
                'province' => $validated['company_province'],
                'postal_code' => $validated['company_postal_code'],
                'status' => 'pending',
            ]);
        });

        return redirect()
            ->route('filament.employer.auth.login')
            ->with('success', 'Employer account created successfully. Your company profile is pending admin approval.');
    }

    public function storeJobseeker(Request $request)
    {
        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'name' => ['required', 'string', 'max:255'],
            'gender' => ['nullable', 'in:male,female,other,prefer_not_to_say'],
            'date_of_birth' => ['nullable', 'date', 'before_or_equal:today'],
            'profile_photo' => ['nullable', 'image', 'max:2048'],

            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:30'],
            'linkedin_url' => ['nullable', 'url', 'max:255'],

            'address' => ['nullable', 'string'],
            'city' => ['nullable', 'string', 'max:100'],
            'province' => ['nullable', 'string', 'max:100'],
            'postal_code' => ['nullable', 'string', 'max:20'],

            'professional_summary' => ['nullable', 'string', 'max:5000'],

            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        $profilePhoto = $request->file('profile_photo')
            ? $request->file('profile_photo')->store('profile-photos', 'public')
            : null;

        User::create([
            'first_name' => $validated['first_name'],
            'last_name' => $validated['last_name'],
            'name' => $validated['name'],
            'gender' => $validated['gender'] ?? null,
            'date_of_birth' => $validated['date_of_birth'] ?? null,
            'profile_photo' => $profilePhoto,

            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'linkedin_url' => $validated['linkedin_url'] ?? null,

            'address' => $validated['address'] ?? null,
            'city' => $validated['city'] ?? null,
            'province' => $validated['province'] ?? null,
            'postal_code' => $validated['postal_code'] ?? null,

            'professional_summary' => $validated['professional_summary'] ?? null,

            'role' => 'jobseeker',
            'is_active' => true,
            'password' => $validated['password'],
        ]);

        return redirect()
            ->route('filament.jobseeker.auth.login')
            ->with('success', 'Jobseeker account created successfully. You can now sign in.');
    }
}
