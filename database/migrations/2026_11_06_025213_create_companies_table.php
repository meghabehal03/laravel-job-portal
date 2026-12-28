<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('companies', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('company_name');
            $table->string('email')->nullable();
            $table->string('contact_number', 30)->nullable();

            $table->string('address')->nullable();
            $table->string('city')->nullable();
            $table->string('province', 100)->nullable();
            $table->string('postal_code', 20)->nullable();

            $table->string('logo')->nullable();
            $table->text('description')->nullable();
            $table->string('website')->nullable();

            $table->string('membership_plan')->default('free');
            $table->unsignedInteger('job_posts_limit')->default(1);
            $table->unsignedInteger('job_posts_remaining')->default(1);

            $table->enum('status', [
                'pending',
                'active',
                'inactive',
                'rejected'
            ])->default('pending');

            $table->timestamps();

            $table->unique('user_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('companies');
    }
};
