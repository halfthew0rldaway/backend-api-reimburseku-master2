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
        Schema::create('company_deposit', function (Blueprint $table) {
            $table->integerIncrements('id_deposit');
            
            $table->string('bank_ref_number', 100)->nullable(false);
            $table->decimal('amount', 15, 2)->nullable(false);
            $table->date('transaction_date')->nullable(false);
            $table->text('notes')->nullable(true);
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('company_deposit');
    }
};
