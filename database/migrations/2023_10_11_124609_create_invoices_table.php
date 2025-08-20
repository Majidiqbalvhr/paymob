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
        Schema::create('invoices', function (Blueprint $table) {
            $table->id()->startingValue(1000);
            $table->unsignedBigInteger('transaction_id')->nullable();
            $table->foreign('transaction_id')->references('id')->on('transactions');
            $table->string('agent_name');
            $table->string('network_name');
            $table->string('agent_email');
            $table->string('country_name');
            $table->string('product_sku');
            $table->string('product_name');
            $table->string('phone_number');
            $table->string('product_category');
            $table->string('transfer_amount');
            $table->string('transfer_fee')->nullable();
            $table->string('receiving_currency_ios');
            $table->string('sending_currency_ios');
            $table->string('receive_value');
            $table->date('created_at')->useCurrent();
            $table->date('updated_at')->useCurrentOnUpdate();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};
