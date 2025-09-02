<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('material_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('name', 200);
            $table->text('description')->nullable();
            $table->decimal('thickness', 5, 2);
            $table->json('dimensions'); // {width, height, area}
            $table->decimal('cutting_length', 8, 2); // mètres linéaires
            $table->integer('quantity')->default(1);
            $table->string('dxf_file_path')->nullable();
            $table->string('preview_image_path')->nullable();
            $table->decimal('calculated_price', 10, 2)->nullable();
            $table->enum('status', ['draft', 'quoted', 'confirmed', 'in_production', 'completed'])->default('draft');
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'status']);
            $table->index(['material_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
