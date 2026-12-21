<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('customer_contracts', function (Blueprint $table) {
            $table->string('status')->default('active')->after('manager_address');
        });
    }

    public function down(): void
    {
        Schema::table('customer_contracts', function (Blueprint $table) {
            $table->dropColumn('status');
        });
    }
};
