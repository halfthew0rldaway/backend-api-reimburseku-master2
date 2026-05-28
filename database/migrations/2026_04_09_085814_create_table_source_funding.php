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
        Schema::create('source_funding', function (Blueprint $table) {
            $table->integerIncrements('id_source_fund');
            $table->string('source_bank_name', 100)->nullable(false);
            $table->string('source_account_number', 100)->nullable(false);
            $table->string('allocation_purpose', 100)->nullable(false);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('source_funding');
    }
};
