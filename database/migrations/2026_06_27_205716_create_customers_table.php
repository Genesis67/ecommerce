<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customers', function (Blueprint $table) {
            // Using UUID as primary key (matches your original design)
            $table->uuid('id')->primary();
            
            // Link to user if they have an account (optional)
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            
            // Customer details
            $table->string('name');
            $table->string('email')->unique();
            $table->string('phone')->nullable();
            
            // Shipping address fields (JSON for flexibility)
            $table->json('address')->nullable();
            $table->string('city')->nullable();
            $table->string('state')->nullable();
            $table->string('country')->default('Nigeria');
            $table->string('postal_code')->nullable();
            
            // Timestamps
            $table->timestamps();
            
            // Indexes
            $table->index('email');
            $table->index('user_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('customers');
    }
};


