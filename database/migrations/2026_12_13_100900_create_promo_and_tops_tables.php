<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Продвижение кейсов (PROMO-01) и снимки топов недели и месяца (RATING-02).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('boosts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('days');
            $table->timestamp('starts_at');
            $table->timestamp('ends_at');
            $table->unsignedInteger('amount')->default(0)->comment('₸, учебная оплата');
            $table->timestamps();

            $table->index('ends_at');
        });

        Schema::create('top_snapshots', function (Blueprint $table) {
            $table->id();
            $table->string('period', 10);
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('position');
            $table->decimal('score', 10, 2);
            $table->timestamp('calculated_at');
            $table->timestamps();

            $table->index(['period', 'calculated_at', 'position']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('top_snapshots');
        Schema::dropIfExists('boosts');
    }
};
