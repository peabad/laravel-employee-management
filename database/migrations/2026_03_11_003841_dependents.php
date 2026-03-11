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
         Schema::create('dependents', function (Blueprint $table)
        {
            $table->id('dependents_id');
            $table->string('fname');
            $table->string('lname');
            $table->string('relationship');
            $table->foreignId('employee_id')->constrained('employees','employees_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
