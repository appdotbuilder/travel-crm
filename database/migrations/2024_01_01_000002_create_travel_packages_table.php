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
        Schema::create('travel_packages', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description');
            $table->string('destination');
            $table->integer('duration_days');
            $table->decimal('price', 10, 2);
            $table->integer('max_capacity');
            $table->integer('available_spots');
            $table->date('start_date');
            $table->date('end_date');
            $table->json('inclusions')->nullable();
            $table->json('exclusions')->nullable();
            $table->enum('status', ['active', 'inactive', 'full', 'cancelled'])->default('active');
            $table->timestamps();
            
            // Indexes for performance
            $table->index('destination');
            $table->index('status');
            $table->index('start_date');
            $table->index(['status', 'start_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('travel_packages');
    }
};