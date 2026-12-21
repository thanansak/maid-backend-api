<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('social_security_contributions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->double('salary_start');
            $table->double('salary_end');
            $table->boolean('type');            // 1 = เปอร์เซ็นต์, 0 = ฟิกค่าเงิน
            $table->double('percentage')->nullable();
            $table->double('fixed_amount')->nullable();
            $table->integer('sort')->default(0);
            $table->boolean('publish')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('social_security_contributions');
    }
};
