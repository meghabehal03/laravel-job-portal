<?php

namespace App\Http\Controllers;

use App\Models\Job;
use App\Models\JobCategory;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        // Base query: approved and non-expired jobs only
        $jobsQuery = Job::query()
            ->where('status', 'approved')
            ->where(function ($query) {
                $query->whereNull('expiry_date')
                    ->orWhereDate('expiry_date', '>=', today());
            });

        // Total available jobs before applying search filters
        $totalJobs = (clone $jobsQuery)->count();

        // Active categories with their available job counts
        $categories = JobCategory::query()
            ->where('is_active', true)
            ->withCount([
                'jobs' => function ($query) {
                    $query->where('status', 'approved')
                        ->where(function ($q) {
                            $q->whereNull('expiry_date')
                                ->orWhereDate('expiry_date', '>=', today());
                        });
                }
            ])
            ->orderBy('sort_order')
            ->take(6)
            ->get();

        // Apply keyword filter
        if ($request->filled('keyword')) {
            $keyword = trim($request->keyword);

            $jobsQuery->where(function ($query) use ($keyword) {
                $query->where('job_title', 'like', "%{$keyword}%")
                    ->orWhere('job_description', 'like', "%{$keyword}%")
                    ->orWhere('job_detail', 'like', "%{$keyword}%")
                    ->orWhere('employer_name', 'like', "%{$keyword}%")
                    ->orWhere('keywords', 'like', "%{$keyword}%");
            });
        }

        // Apply location filter
        if ($request->filled('location')) {
            $location = trim($request->location);

            $jobsQuery->where(function ($query) use ($location) {
                $query->where('city', 'like', "%{$location}%")
                    ->orWhere('province', 'like', "%{$location}%")
                    ->orWhere('postal_code', 'like', "%{$location}%")
                    ->orWhere('address', 'like', "%{$location}%");
            });
        }

        // Apply category filter
        if ($request->filled('category')) {
            $jobsQuery->where('category_id', $request->category);
        }

        // Count jobs matching current filters
        $filteredJobsCount = (clone $jobsQuery)->count();

        // Latest matching jobs
        $featuredJobs = $jobsQuery
            ->with(['company', 'category'])
            ->latest('posted_at')
            ->take(9)
            ->get();

        return view('welcome', compact(
            'totalJobs',
            'categories',
            'featuredJobs',
            'filteredJobsCount'
        ));
    }
}
