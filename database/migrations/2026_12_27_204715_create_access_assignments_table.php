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
        Schema::create('access_assignments', function (Blueprint $table) {
            $table->id();
            // FK - Employee
            $table->foreignId('employee_id')->constrained()->onDelete('cascade');
            // FK - Application
            $table->foreignId('application_id')->constrained()->onDelete('cascade');
    
            $table->string('role', 30);
            $table->string('status', 20);
            $table->date('assigned_date');
            $table->date('expiry_date')->nullable();
            // Prevents employee from being assigned to same application twice
            $table->unique(['employee_id', 'application_id']);
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('access_assignments');
    }
};
