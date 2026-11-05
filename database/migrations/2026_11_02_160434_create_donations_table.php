<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('donations', function (Blueprint $table) {
            $table->id();
            
            // foreignId links to the 'id' column on the 'people' table.
            // onDelete('cascade') means if a person is deleted, all their donations are deleted too.
            $table->foreignId('person_id')->constrained('people')->onDelete('cascade');
            
            // decimal() is used for money. '8, 2' means up to 8 digits total, 2 after the decimal (e.g., 999999.99).
            $table->decimal('amount', 8, 2);
            $table->dateTime('donation_date');
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('donations');
    }
};