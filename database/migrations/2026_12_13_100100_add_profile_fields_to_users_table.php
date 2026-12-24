<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 20)->default('customer')->after('password')->index();
            $table->string('avatar')->nullable()->after('role');
            $table->foreignId('city_id')->nullable()->after('avatar')->constrained()->nullOnDelete();
            $table->string('phone', 32)->nullable()->after('city_id');
            $table->boolean('is_blocked')->default(false)->after('phone');
            $table->text('block_reason')->nullable()->after('is_blocked');
            $table->string('referral_code', 32)->nullable()->unique()->after('block_reason');
            $table->foreignId('referred_by')->nullable()->after('referral_code')->constrained('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('referred_by');
            $table->dropConstrainedForeignId('city_id');
            $table->dropUnique(['referral_code']);
            $table->dropIndex(['role']);
            $table->dropColumn(['role', 'avatar', 'phone', 'is_blocked', 'block_reason', 'referral_code']);
        });
    }
};
