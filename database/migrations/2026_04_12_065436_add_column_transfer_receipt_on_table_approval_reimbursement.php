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
        Schema::table('approval_reimbursement', function (Blueprint $table) {
            $table->string('transfer_receipt', 255)->nullable(true);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('approval_reimbursement', function (Blueprint $table) {
            $table->dropColumn('transfer_receipt');
        });
    }
};
