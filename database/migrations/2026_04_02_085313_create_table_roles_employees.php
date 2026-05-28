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
        Schema::create('roles_employees', function (Blueprint $table) {
            $table->unsignedInteger('role_id',false);
            $table->unsignedInteger('employees_id',false);
            $table->primary(['role_id', 'employees_id']);
            $table->foreign('role_id')->on('role')->references('id_role');
            $table->foreign('employees_id')->on('employees')->references('id_employees');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('roles_employees');
    }
};
