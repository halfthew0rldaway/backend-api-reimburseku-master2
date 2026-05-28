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
        Schema::create('reimbursement_message', function (Blueprint $table) {
            $table->integerIncrements('id_message');
            $table->unsignedInteger('receiver_id')->nullable(false);
            $table->unsignedInteger('sender_id')->nullable(false);
            $table->foreign('receiver_id')->references('id_employees')->on('employees');
            $table->foreign('sender_id')->references('id_employees')->on('employees');
            $table->string('message_content', 100)->nullable(false);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reimbursement_message');
    }
};
