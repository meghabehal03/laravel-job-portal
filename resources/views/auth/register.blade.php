
@extends('layouts.app')

@section('content')

<section class="pxp-register-page pt-100 pb-100">
        <div class="pxp-container">
        <div class="row justify-content-center">
            <div class="col-12 col-lg-9 col-xl-8">

<div class="pxp-register-card p-4 p-md-5" style ="background-color: var(--pxpMainColorLight);">
                    <div class="text-center mb-4">
                        <h2 class="pxp-section-h2">
                            {{ $role === 'employer' ? 'Employer Create Account' : 'Jobseeker Create Account' }}
                        </h2>

                        <p class="pxp-text-light">
                            {{ $role === 'employer'
                                ? 'Create your employer account and register your company.'
                                : 'Create your jobseeker account and start finding opportunities.' }}
                        </p>
                    </div>

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST"
                          action="{{ $role === 'employer' ? route('employer.register.store') : route('jobseeker.register.store') }}"
                          enctype="multipart/form-data">

                        @csrf

                        <h5 class="mb-3">Personal Information</h5>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">First Name *</label>
                                <input type="text" name="first_name" class="form-control"
                                       value="{{ old('first_name') }}" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Last Name *</label>
                                <input type="text" name="last_name" class="form-control"
                                       value="{{ old('last_name') }}" required>
                            </div>

                            <div class="col-12 mb-3">
                                <label class="form-label">Full Name *</label>
                                <input type="text" name="name" class="form-control"
                                       value="{{ old('name') }}" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Gender</label>
                                <select name="gender" class="form-select">
                                    <option value="">Select Gender</option>
                                    <option value="male" @selected(old('gender') === 'male')>Male</option>
                                    <option value="female" @selected(old('gender') === 'female')>Female</option>
                                    <option value="other" @selected(old('gender') === 'other')>Other</option>
                                    <option value="prefer_not_to_say" @selected(old('gender') === 'prefer_not_to_say')>Prefer not to say</option>
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Date of Birth</label>
                                <input type="date" name="date_of_birth" class="form-control"
                                       value="{{ old('date_of_birth') }}"
                                       max="{{ date('Y-m-d') }}">
                            </div>

                            <div class="col-12 mb-3">
                                <label class="form-label">Profile Photo</label>
                                <input type="file" name="profile_photo"
                                       class="form-control" accept="image/*">
                            </div>
                        </div>

                        <hr class="my-4">

                        <h5 class="mb-3">Contact Information</h5>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email Address *</label>
                                <input type="email" name="email" class="form-control"
                                       value="{{ old('email') }}" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Phone Number</label>
                                <input type="text" name="phone" class="form-control"
                                       value="{{ old('phone') }}">
                            </div>

                            <div class="col-12 mb-3">
                                <label class="form-label">LinkedIn Profile URL</label>
                                <input type="url" name="linkedin_url" class="form-control"
                                       value="{{ old('linkedin_url') }}"
                                       placeholder="https://linkedin.com/in/your-profile">
                            </div>
                        </div>

                        <hr class="my-4">

                        <h5 class="mb-3">Address Information</h5>

                        <div class="row">
                            <div class="col-12 mb-3">
                                <label class="form-label">Street Address</label>
                                <textarea name="address" class="form-control" rows="2">{{ old('address') }}</textarea>
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label">City</label>
                                <input type="text" name="city" class="form-control"
                                       value="{{ old('city') }}">
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label">Province</label>
                                <input type="text" name="province" class="form-control"
                                       value="{{ old('province') }}">
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label">Postal Code</label>
                                <input type="text" name="postal_code" class="form-control"
                                       value="{{ old('postal_code') }}">
                            </div>
                        </div>

                        <hr class="my-4">

                        <h5 class="mb-3">Professional Information</h5>

                        <div class="mb-3">
                            <label class="form-label">Professional Summary</label>
                            <textarea name="professional_summary"
                                      class="form-control"
                                      rows="4">{{ old('professional_summary') }}</textarea>
                        </div>

                        @if($role === 'employer')

                            <hr class="my-4">

                            <h5 class="mb-3">Company Information</h5>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Company Name *</label>
                                    <input type="text" name="company_name" class="form-control"
                                           value="{{ old('company_name') }}" required>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Company Email *</label>
                                    <input type="email" name="company_email" class="form-control"
                                           value="{{ old('company_email') }}" required>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Company Contact Number *</label>
                                    <input type="text" name="company_contact_number" class="form-control"
                                           value="{{ old('company_contact_number') }}" required>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Company Website</label>
                                    <input type="url" name="company_website" class="form-control"
                                           value="{{ old('company_website') }}"
                                           placeholder="https://example.com">
                                </div>

                                <div class="col-12 mb-3">
                                    <label class="form-label">Company Logo</label>
                                    <input type="file" name="company_logo"
                                           class="form-control" accept="image/*">
                                </div>

                                <div class="col-12 mb-3">
                                    <label class="form-label">Company Description</label>
                                    <textarea name="company_description" class="form-control"
                                              rows="4">{{ old('company_description') }}</textarea>
                                </div>

                                <div class="col-12 mb-3">
                                    <label class="form-label">Company Address</label>
                                    <textarea name="company_address" class="form-control"
                                              rows="2">{{ old('company_address') }}</textarea>
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Company City *</label>
                                    <input type="text" name="company_city" class="form-control"
                                           value="{{ old('company_city') }}" required>
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Company Province *</label>
                                    <input type="text" name="company_province" class="form-control"
                                           value="{{ old('company_province') }}" required>
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Company Postal Code *</label>
                                    <input type="text" name="company_postal_code" class="form-control"
                                           value="{{ old('company_postal_code') }}" required>
                                </div>
                            </div>

                        @endif

                        <hr class="my-4">

                        <h5 class="mb-3">Account Information</h5>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Password *</label>
                                <input type="password" name="password"
                                       class="form-control" minlength="8" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Confirm Password *</label>
                                <input type="password" name="password_confirmation"
                                       class="form-control" minlength="8" required>
                            </div>
                        </div>

                        <button type="submit"
                                class="btn rounded-pill pxp-nav-btn w-100 mt-3">
                            Create {{ $role === 'employer' ? 'Employer' : 'Jobseeker' }} Account
                        </button>

                        <div class="text-center mt-4">
                            Already have an account?

                            @if($role === 'employer')
                                <a href="{{ route('filament.employer.auth.login') }}">Sign in</a>
                            @else
                                <a href="{{ route('filament.jobseeker.auth.login') }}">Sign in</a>
                            @endif
                        </div>

                    </form>
                </div>

            </div>
        </div>
    </div>
</section>

@endsection
