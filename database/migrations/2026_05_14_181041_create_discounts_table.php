<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('discounts', function (Blueprint $table) {
            $table->id();
            // Polymorphic owner — a Discount can attach to a Category, Customer, Product, etc.
            $table->morphs('discountable');
            $table->string('label');
            // 'percentage' = % of running total; 'fixed' = flat pence off.
            $table->enum('type', ['percentage', 'fixed']);
            // For percentage: basis points (500 = 5.00%). For fixed: pence.
            $table->unsignedInteger('amount');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('discounts');
    }
};
