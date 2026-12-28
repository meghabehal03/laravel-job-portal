
@extends('layouts.app')

@section('content')

{{-- HERO SECTION --}}
<section class="pxp-hero vh-100" style="background-color: var(--pxpMainColorLight);">
    <div class="pxp-hero-caption">
        <div class="pxp-container">
            <div class="row pxp-pl-80 align-items-center justify-content-between">

                <div class="col-12 col-xl-6 col-xxl-5">
                    <h1>
                        Find the perfect<br>
                        <span style="color: var(--pxpMainColor);">job</span> for you
                    </h1>

                    <div class="pxp-hero-subtitle mt-3 mt-lg-4">
                        Discover your next career opportunity through
                        <strong>{{ number_format($totalJobs) }}</strong> available jobs in Canada.
                    </div>

                    <div class="pxp-hero-form pxp-hero-form-round mt-3 mt-lg-4">
                        <form class="row gx-3 align-items-center" action="{{ route('home') }}" method="GET">

                            <div class="col-12 col-sm">
                                <div class="mb-3 mb-sm-0">
                                    <input
                                        type="text"
                                        name="keyword"
                                        class="form-control"
                                        placeholder="Job Title or Keyword"
                                        value="{{ request('keyword') }}"
                                    >
                                </div>
                            </div>

                            <div class="col-12 col-sm pxp-has-left-border">
                                <div class="mb-3 mb-sm-0">
                                    <input
                                        type="text"
                                        name="location"
                                        class="form-control"
                                        placeholder="City, Province or Postal Code"
                                        value="{{ request('location') }}"
                                    >
                                </div>
                            </div>

                            <div class="col-12 col-sm-auto">
                                <button type="submit">
                                    <span class="fa fa-search"></span>
                                </button>
                            </div>

                        </form>
                    </div>

                    @if(request()->hasAny(['keyword', 'location', 'category']))
                        <div class="mt-3">
                            <strong>{{ $filteredJobsCount }}</strong> matching jobs found.
                            <a href="{{ route('home') }}">Clear filters</a>
                        </div>
                    @endif
                </div>

                <div class="d-none d-xl-block col-xl-5 position-relative">
                    <div class="pxp-hero-cards-container pxp-animate-cards pxp-mouse-move" data-speed="160">
                        <div class="pxp-hero-card pxp-cover pxp-cover-top"
                             style="background-image: url('{{ asset('images/hero-bg-1.jpg') }}');"></div>
                        <div class="pxp-hero-card-dark"></div>
                        <div class="pxp-hero-card-light"></div>
                    </div>

                    <div class="pxp-hero-card-info-container pxp-mouse-move" data-speed="60">
                        <div class="pxp-hero-card-info pxp-animate-bounce">

                            @forelse($categories->take(5) as $category)
                                <div class="pxp-hero-card-info-item">
                                    <div class="pxp-hero-card-info-item-number">
                                        {{ number_format($category->jobs_count) }}
                                        <span>job offers</span>
                                    </div>
                                    <div class="pxp-hero-card-info-item-description">
                                        {{ $category->name }}
                                    </div>
                                </div>
                            @empty
                                <div class="pxp-hero-card-info-item">
                                    <div class="pxp-hero-card-info-item-description">
                                        Explore career opportunities in Canada
                                    </div>
                                </div>
                            @endforelse

                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <div class="pxp-hero-right-bg-card pxp-has-animation"></div>
</section>


{{-- JOB CATEGORIES --}}
<section class="mt-100">
    <div class="pxp-container">

        <h2 class="pxp-section-h2 text-center">Search by Category</h2>
        <p class="pxp-text-light text-center">
            Explore career opportunities by job category
        </p>

        <div class="row mt-4 mt-md-5 pxp-animate-in pxp-animate-in-top">

            @forelse($categories as $category)
                <div class="col-12 col-md-4 col-lg-3 col-xxl-2 pxp-categories-card-1-container">

                    <a href="{{ route('home', ['category' => $category->id]) }}"
                       class="pxp-categories-card-1">

                        <div class="pxp-categories-card-1-icon-container">
                            <div class="pxp-categories-card-1-icon">
                                <span class="fa {{ $category->icon ?: 'fa-briefcase' }}"></span>
                            </div>
                        </div>

                        <div class="pxp-categories-card-1-title">
                            {{ $category->name }}
                        </div>

                        <div class="pxp-categories-card-1-subtitle">
                            {{ number_format($category->jobs_count) }} open positions
                        </div>

                    </a>
                </div>
            @empty
                <div class="col-12 text-center">
                    <p>No job categories available currently.</p>
                </div>
            @endforelse

        </div>

        <div class="mt-4 mt-md-5 text-center pxp-animate-in pxp-animate-in-top">
            <a href="{{ route('home') }}" class="btn rounded-pill pxp-section-cta">
                All Categories <span class="fa fa-angle-right"></span>
            </a>
        </div>

    </div>
</section>


{{-- FEATURED JOBS --}}
<section id="featured-jobs" class="mt-100 pt-100 pb-100"
         style="background-color: var(--pxpSecondaryColorLight);">

    <div class="pxp-container">

        <h2 class="pxp-section-h2 text-center">
            @if(request()->filled('keyword') || request()->filled('location') || request()->filled('category'))
                Search Results
            @else
                Latest Job Offers
            @endif
        </h2>

        <p class="pxp-text-light text-center">
            {{ $filteredJobsCount }} job opportunities available
        </p>

        <div class="row mt-4 mt-md-5 pxp-animate-in pxp-animate-in-top">

            @forelse($featuredJobs as $job)

                <div class="col-md-6 col-xl-4 col-xxl-3 pxp-jobs-card-1-container">

                    <div class="pxp-jobs-card-1 pxp-has-shadow">

                        <div class="pxp-jobs-card-1-top">

                            <a href="{{ route('home', ['category' => $job->category_id]) }}"
                               class="pxp-jobs-card-1-category">

                                <div class="pxp-jobs-card-1-category-icon">
                                    <span class="fa {{ $job->category?->icon ?: 'fa-briefcase' }}"></span>
                                </div>

                                <div class="pxp-jobs-card-1-category-label">
                                    {{ $job->category?->name ?? 'General' }}
                                </div>
                            </a>

                            <a href="#featured-jobs" class="pxp-jobs-card-1-title">
                                {{ $job->job_title }}
                            </a>

                            <div class="pxp-jobs-card-1-details">

                                <div class="pxp-jobs-card-1-location">
                                    <span class="fa fa-map-marker"></span>
                                    {{ collect([$job->city, $job->province])->filter()->implode(', ') ?: 'Canada' }}
                                </div>

                                <div class="pxp-jobs-card-1-type">
                                    {{ $job->job_type ?: 'Job' }}
                                </div>

                            </div>

                            @if($job->salary)
                                <div class="mt-2">
                                    <strong>
                                        CAD ${{ number_format((float) $job->salary, 2) }}
                                    </strong>
                                    @if($job->salary_period)
                                        <span class="pxp-text-light">
                                            / {{ $job->salary_period }}
                                        </span>
                                    @endif
                                </div>
                            @endif

                        </div>

                        <div class="pxp-jobs-card-1-bottom">

                            <div class="pxp-jobs-card-1-bottom-left">

                                <div class="pxp-jobs-card-1-date pxp-text-light">
                                    {{ $job->posted_at?->diffForHumans() ?? 'Recently posted' }}
                                </div>

                                <div class="pxp-jobs-card-1-company">
                                    {{ $job->company?->company_name ?? $job->employer_name ?? 'Employer' }}
                                </div>

                            </div>

                            <div class="pxp-jobs-card-1-company-logo"
                                 @if($job->company?->logo)
                                    style="background-image: url('{{ asset('storage/' . $job->company->logo) }}');"
                                 @endif>
                            </div>

                        </div>

                    </div>
                </div>

            @empty

                <div class="col-12 text-center py-5">
                    <h4>No jobs found</h4>
                    <p class="pxp-text-light">
                        Try another keyword or location to find available jobs.
                    </p>
                    <a href="{{ route('home') }}" class="btn rounded-pill pxp-section-cta">
                        View All Jobs
                    </a>
                </div>

            @endforelse

        </div>

        <div class="mt-4 mt-md-5 text-center pxp-animate-in pxp-animate-in-top">
            <a href="{{ route('home') }}" class="btn rounded-pill pxp-section-cta">
                All Job Offers <span class="fa fa-angle-right"></span>
            </a>
        </div>

    </div>
</section>

{{-- CONTACT US SECTION --}}
<section id="contact-us" class="mt-100 pt-100 pb-100"
         style="background-color: var(--pxpMainColorLight);">

    <div class="pxp-container">

        <div class="text-center">
            <h2 class="pxp-section-h2">Contact Us</h2>
            <p class="pxp-text-light">
                Have a question or need assistance? Get in touch with our team.
            </p>
        </div>

        <div class="row justify-content-center mt-4 mt-md-5">
            <div class="col-12 col-lg-8 col-xl-7">

                <div class="pxp-jobs-card-1 pxp-has-shadow p-4 p-md-5">

                    @if(session('contact_success'))
                        <div class="alert alert-success">
                            {{ session('contact_success') }}
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('contact.store') }}" method="POST">
                        @csrf

                        <div class="row">

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Full Name *</label>
                                <input type="text"
                                       name="name"
                                       class="form-control"
                                       placeholder="Enter your full name"
                                       value="{{ old('name') }}"
                                       required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email Address *</label>
                                <input type="email"
                                       name="email"
                                       class="form-control"
                                       placeholder="Enter your email"
                                       value="{{ old('email') }}"
                                       required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Phone Number</label>
                                <input type="text"
                                       name="phone"
                                       class="form-control"
                                       placeholder="Enter your phone number"
                                       value="{{ old('phone') }}">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Subject *</label>
                                <input type="text"
                                       name="subject"
                                       class="form-control"
                                       placeholder="Enter subject"
                                       value="{{ old('subject') }}"
                                       required>
                            </div>

                            <div class="col-12 mb-3">
                                <label class="form-label">Your Message *</label>
                                <textarea name="message"
                                          class="form-control"
                                          rows="6"
                                          placeholder="Write your message here..."
                                          required>{{ old('message') }}</textarea>
                            </div>

                            <div class="col-12 mt-2">
                                <button type="submit"
                                        class="btn rounded-pill pxp-section-cta">
                                    Send Message
                                    <span class="fa fa-angle-right"></span>
                                </button>
                            </div>

                        </div>
                    </form>

                </div>

            </div>
        </div>

    </div>
</section>

@endsection
