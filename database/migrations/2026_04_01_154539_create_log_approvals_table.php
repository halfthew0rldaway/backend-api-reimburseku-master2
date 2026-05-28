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
        Schema::create('log_approval', function (Blueprint $table) {
            $table->integerIncrements('id_log');
            $table->unsignedInteger('approval_id')->nullable(false);
            $table->unsignedInteger('employees_id')->nullable(false);
            $table->foreign('employees_id')->references('id_employees')->on('employees');
            $table->foreign('approval_id')->references('id_approval')->on('approval_reimbursement');
            $table->enum('action', ['SUBMIT','PAID', 'APPROVED', 'REJECTED', 'DELETE'])->default('SUBMIT');
            $table->text('comments')->nullable(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('log_approval');
    }
};
