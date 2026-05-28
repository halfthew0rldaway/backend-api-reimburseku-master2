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
        Schema::create('employees', function (Blueprint $table) {

            $table->integerIncrements('id_employees');
            $table->string("name",100)->nullable(false);
            $table->string("email",100)->nullable(false);
            $table->string("password",100)->nullable(false);
            $table->string("phone",100)->nullable(false);
            $table->text("address")->nullable(true);
            $table->string("position",100)->nullable(false);
            $table->unsignedInteger('role_id');
            $table->unsignedInteger('account_payout_id')->nullable(true);

            $table->foreign('role_id')->references('id_role')->on('role');
            $table->foreign('account_payout_id')->references('id_account_payout')->on('account_payout');

        
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
