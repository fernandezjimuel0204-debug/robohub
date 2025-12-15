<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('robotics_parts', function (Blueprint $table) {
            $table->id();
            $table->string('part_code')->unique();
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('category');
            $table->integer('quantity_total');
            $table->integer('quantity_available');
            $table->integer('quantity_in_use')->default(0);
            $table->integer('usage_count')->default(0);
            $table->enum('status', ['available', 'maintenance', 'lost', 'damaged'])->default('available');
            $table->string('location')->nullable();
            $table->string('image_url')->nullable();
            $table->decimal('price', 10, 2)->nullable();
            $table->date('purchase_date')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('robotics_parts');
    }
};