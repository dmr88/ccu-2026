<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Биржа заданий (DEAL-08). Создаётся до сделок, потому что сделка ссылается на задание.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tasks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained('users')->cascadeOnDelete();
            $table->string('title');
            $table->text('description');
            $table->unsignedBigInteger('budget')->nullable()->comment('₸');
            $table->foreignId('city_id')->nullable()->constrained()->nullOnDelete();
            $table->string('status', 20)->default('open')->index();
            $table->timestamps();
        });

        Schema::create('task_responses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('task_id')->constrained()->cascadeOnDelete();
            $table->foreignId('designer_id')->constrained('users')->cascadeOnDelete();
            $table->text('message');
            $table->unsignedBigInteger('price')->nullable()->comment('₸');
            $table->timestamps();

            $table->unique(['task_id', 'designer_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('task_responses');
        Schema::dropIfExists('tasks');
    }
};
