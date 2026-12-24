<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Профиль дизайнера (PROFILE-01…05), рейтинг (RATING-01) и PRO (PROMO-03).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('designer_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('slug')->unique();
            $table->text('bio')->nullable();
            $table->unsignedTinyInteger('experience_years')->nullable();
            $table->json('services')->nullable()->comment('[{name, price_from}]');
            $table->string('instagram')->nullable();
            $table->boolean('is_verified')->default(false);
            $table->timestamp('pro_until')->nullable();
            $table->foreignId('pinned_project_id')->nullable()->constrained('projects')->nullOnDelete();
            $table->decimal('rating', 5, 2)->default(0)->index();
            $table->unsignedInteger('response_median_minutes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('designer_profiles');
    }
};
