<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Просмотры (PROJECT-05), лайки и избранное (SOCIAL-01, 02), подборки (SOCIAL-03).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('project_views', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('ip_hash', 64);
            $table->date('viewed_on');
            $table->timestamps();

            $table->unique(['project_id', 'ip_hash', 'viewed_on']);
            $table->index('viewed_on');
        });

        // Время создания лайка и избранного нужно для топов и сортировки «популярные за 30 дней»
        foreach (['likes', 'favorites'] as $name) {
            Schema::create($name, function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->foreignId('project_id')->constrained()->cascadeOnDelete();
                $table->timestamps();

                $table->unique(['user_id', 'project_id']);
                $table->index(['project_id', 'created_at']);
            });
        }

        Schema::create('collections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->boolean('is_public')->default(false);
            $table->timestamps();
        });

        Schema::create('collection_project', function (Blueprint $table) {
            $table->foreignId('collection_id')->constrained()->cascadeOnDelete();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->timestamps();

            $table->primary(['collection_id', 'project_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('collection_project');
        Schema::dropIfExists('collections');
        Schema::dropIfExists('favorites');
        Schema::dropIfExists('likes');
        Schema::dropIfExists('project_views');
    }
};
