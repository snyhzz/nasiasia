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
        Schema::create('nutrition_labels', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->integer('calories')->nullable(); // kcal
            $table->decimal('protein', 5, 2)->nullable(); // gram
            $table->decimal('carbohydrates', 5, 2)->nullable(); // gram
            $table->decimal('fat', 5, 2)->nullable(); // gram
            $table->decimal('fiber', 5, 2)->nullable(); // gram
            $table->decimal('sugar', 5, 2)->nullable(); // gram
            $table->decimal('sodium', 5, 2)->nullable(); // mg
            $table->decimal('cholesterol', 5, 2)->nullable(); // mg
            $table->string('vitamins')->nullable(); // JSON or comma-separated
            $table->string('minerals')->nullable(); // JSON or comma-separated
            $table->text('allergens')->nullable();
            $table->text('dietary_info')->nullable(); // vegan, vegetarian, gluten-free, etc
            $table->timestamps();
            
            // Indexes
            $table->unique('product_id');
            $table->index('calories');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('nutrition_labels');
    }
};
