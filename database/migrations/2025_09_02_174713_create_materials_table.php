<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('materials', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->onDelete('cascade');
            $table->string('name', 100);
            $table->string('slug', 120)->unique();
            $table->text('description')->nullable();
            $table->json('thickness_options'); // [1, 2, 3, 5, 10]
            $table->decimal('base_price_per_m2', 8, 2);
            $table->decimal('cutting_price_per_meter', 8, 2);
            $table->decimal('min_thickness', 5, 2);
            $table->decimal('max_thickness', 5, 2);
            $table->decimal('density', 8, 2)->nullable(); // kg/m3
            $table->json('properties')->nullable(); // propriétés spécifiques
            $table->string('image')->nullable();
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();

            $table->index(['category_id', 'is_active']);
            $table->index(['is_active', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('materials');
    }
};
