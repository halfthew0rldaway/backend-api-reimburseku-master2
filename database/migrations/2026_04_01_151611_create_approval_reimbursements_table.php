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
        Schema::create('approval_reimbursement', function (Blueprint $table) {
            $table->integerIncrements('id_approval');
            $table->unsignedInteger('request_id')->nullable(false);
            $table->foreign('request_id')->references('id_request')->on('reimbursement_request');
            $table->dateTime('date_submitted');
            $table->dateTime('date_approved')->nullable(true);
            $table->decimal('total_amount', 15, 2)->nullable(true);
            $table->enum('status', ['PENDING','PAID', 'REJECTED', 'APPROVED'])->default('PENDING');
            $table->string('rejection_reason', 100)->nullable(true);

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('approval_reimbursement');
    }
};
