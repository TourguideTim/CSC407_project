<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('people', function (Blueprint $table) {
            $table->id(); // Creates an auto-incrementing primary key named 'id'
            
            // Basic string columns (translates to VARCHAR in MySQL)
            $table->string('first_name');
            $table->string('last_name');
            
            // unique() prevents duplicate emails, nullable() allows it to be left blank
            $table->string('email')->unique()->nullable();
            
            // nullable() allows phone numbers to be optional
            $table->string('phone')->nullable();
            
            // Automatically creates 'created_at' and 'updated_at' timestamp columns
            $table->timestamps(); 
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('people'); // Deletes the table if we roll back the migration
    }
};