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
        Schema::create('employees', function (Blueprint $table)
        {
            $table->id('employees_id');
            $table->string('fname');
            $table->string('lname');
            $table->string('email');
            $table->string('phone_number');
            $table->date('hire_date');
            $table->foreignId('job_id')->constrained('job','jobs_id');
            $table->decimal('salary', 10, 2);
            $table->foreignId('manager_id')->constrained('employees','employees_id');
            $table->foreignId('department_id')->constrained('departments','departments_id');
            $table->foreignId('region_id')->constrained('regions','region_id');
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
