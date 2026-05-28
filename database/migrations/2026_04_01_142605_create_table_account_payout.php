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
        Schema::create('account_payout', function (Blueprint $table) {
            $table->integerIncrements('id_account_payout');
            $table->unsignedInteger('provider_id');

            $table->foreign('provider_id')->references('id_provider')->on('provider');

            $table->string('account_number', 100)->nullable(false);
            $table->string('account_holder_name', 100)->nullable(false);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('account_payout');
    }
};
