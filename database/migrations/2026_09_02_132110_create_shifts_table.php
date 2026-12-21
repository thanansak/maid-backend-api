<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('shifts', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('name');
            $table->time('start_time');
            $table->time('end_time');
            $table->boolean('has_break')->default(false);
            $table->time('break_start')->nullable();
            $table->time('break_end')->nullable();
            $table->decimal('work_hours', 5, 2)->default(0);
            $table->integer('grace_period_late')->default(0)->comment('Minutes allowed to be late');
            $table->json('work_days')->nullable()->comment('Array of working days, e.g. ["Mon", "Tue"]');
            $table->boolean('is_active')->default(true);
            $table->enum('half_day_leave_type', ['SHOW_BREAK_TIME', 'DEDUCT_ACTUAL', 'ALWAYS_HALF_DAY'])->default('ALWAYS_HALF_DAY');
            $table->enum('full_shift_leave_deduct', ['ONE_DAY', 'HALF_DAY_FOR_HALF_SHIFT'])->default('ONE_DAY');
            $table->json('daily_worker_rules')->nullable()->comment('JSON config for holiday/weekly off pay');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shifts');
    }
};
