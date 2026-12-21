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
        Schema::table('incomes', function (Blueprint $table) {
            $table->string('vat_type', 20)->nullable()->after('note')->comment('ประเภท VAT (none, vat_7)');
            $table->string('withholding_tax_type', 20)->nullable()->after('vat_amount')->comment('อัตราหัก ณ ที่จ่าย (none, tax_1, tax_3, tax_5)');
        });

        Schema::table('expenses', function (Blueprint $table) {
            $table->string('vat_type', 20)->nullable()->after('note')->comment('ประเภท VAT (none, vat_7)');
            $table->string('withholding_tax_type', 20)->nullable()->after('vat_amount')->comment('อัตราหัก ณ ที่จ่าย (none, tax_1, tax_3, tax_5)');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('incomes', function (Blueprint $table) {
            $table->dropColumn(['vat_type', 'withholding_tax_type']);
        });

        Schema::table('expenses', function (Blueprint $table) {
            $table->dropColumn(['vat_type', 'withholding_tax_type']);
        });
    }
};
