<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('log_company_deposit', function (Blueprint $table) {
            $table->integerIncrements('id_log_company_deposit');
            $table->unsignedInteger('deposit_id')->nullable(false);
            $table->foreign('deposit_id')->references('id_deposit')->on('company_deposit');
            $table->enum('action', ['SUBMIT', 'UPDATE', 'RECOVERY', 'DELETE'])->default('SUBMIT');
            $table->text('comments')->nullable(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('log_company_deposits');
    }
};
