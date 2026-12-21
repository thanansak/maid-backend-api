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
        Schema::create('banks', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('title_en', 255)->nullable()->comment('ชื่อธนาคารอังกฤษ');
            $table->string('title_th', 255)->nullable()->comment('ชื่อธนาคารไทย');
            $table->integer('sort')->default(0)->comment('ลำดับการแสดงผล');
            $table->boolean('publish')->default(1)->comment('สถานะการเผยแพร่ (1 = เผยแพร่, 0 = ไม่เผยแพร่)');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('banks');
    }
};
