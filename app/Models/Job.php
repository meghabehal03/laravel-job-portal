<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Job extends Model
{
    protected $fillable = [
        'company_id',
        'category_id',
        'job_title',
        'employer_name',
        'address',
        'city',
        'province',
        'postal_code',
        'logo',
        'job_detail',
        'job_description',
        'salary',
        'salary_period',
        'min_experience',
        'min_education',
        'job_type',
        'keywords',
        'posted_at',
        'expiry_date',
        'views',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'keywords' => 'array',
            'salary' => 'decimal:2',
            'posted_at' => 'date',
            'expiry_date' => 'date',
        ];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(JobCategory::class, 'category_id');
    }

    public function applications(): HasMany
    {
        return $this->hasMany(JobApplication::class);
    }
}
