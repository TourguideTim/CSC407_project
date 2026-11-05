<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // This is a "pivot table" used for Many-to-Many relationships.
        // It connects people to the events they are attending.
        Schema::create('event_person', function (Blueprint $table) {
            $table->id();
            
            // constrained() automatically guesses the table name ('events') based on 'event_id'
            $table->foreignId('event_id')->constrained()->onDelete('cascade');
            
            // We explicitly tell it to look at the 'people' table for 'person_id'
            $table->foreignId('person_id')->constrained('people')->onDelete('cascade');
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('event_person');
    }
};