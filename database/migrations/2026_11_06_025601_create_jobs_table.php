
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jobs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->cascadeOnDelete();
            $table->foreignId('category_id')->constrained('job_categories');

            $table->string('job_title');
            $table->string('employer_name')->nullable();

            $table->string('address')->nullable();
            $table->string('city');
            $table->string('province');
            $table->string('postal_code')->nullable();

            $table->string('logo')->nullable();
            $table->longText('job_detail')->nullable();
            $table->longText('job_description')->nullable();

            $table->decimal('salary', 12, 2)->nullable();
            $table->string('salary_period')->default('yearly');

            $table->string('min_experience')->nullable();
            $table->string('min_education')->nullable();

            $table->string('job_type')->default('full_time');
            $table->json('keywords')->nullable();

            $table->date('posted_at')->nullable();
            $table->date('expiry_date')->nullable();

            $table->unsignedInteger('views')->default(0);

            $table->string('status')->default('pending');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jobs');
    }
};
