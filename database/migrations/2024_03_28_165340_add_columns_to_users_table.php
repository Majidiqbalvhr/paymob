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
        Schema::table('users', function (Blueprint $table) {
            $table->string('shop_company_name')->nullable();
            $table->string('shop_company_address')->nullable();
            $table->string('codice_fiscal')->nullable();
            $table->string('piva_number')->nullable();
            $table->string('pec_id')->nullable();
            $table->string('codice_univoco')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('shop_company_name');
            $table->dropColumn('shop_company_address');
            $table->dropColumn('codice_fiscal');
            $table->dropColumn('piva_number');
            $table->dropColumn('pec_id');
            $table->dropColumn('codice_univoco');
        });
    }
};
