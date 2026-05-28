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
        Schema::create('reimbursement_request', function (Blueprint $table) {
            $table->integerIncrements('id_request');
            $table->unsignedInteger('category_id')->nullable(false);
            $table->unsignedInteger('employees_id')->nullable(false);

            $table->text('description')->nullable(true);
            $table->date('expense_date');
            $table->string('attachment_url', 255)->nullable(false);
            $table->decimal('amount', 15, 2)->unsigned();
            $table->foreign('employees_id')->references('id_employees')->on('employees');
            $table->foreign('category_id')->references('id_category')->on('category');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reimbursement_request');
    }
};
