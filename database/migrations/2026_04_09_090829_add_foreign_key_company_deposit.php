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
        //
        Schema::table('company_deposit', function (Blueprint $table) {
            $table->unsignedInteger('source_fund_id')->nullable(false);
            $table->foreign('source_fund_id')->references('id_source_fund')->on('source_funding');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('company_deposit', function (Blueprint $table) {
            $table->dropColumn('source_fund_id');
        });
    }
};
