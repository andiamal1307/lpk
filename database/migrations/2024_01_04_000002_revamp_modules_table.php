<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Drop existing modules & cart_items, rebuild cleanly
        Schema::dropIfExists('cart_items');
        Schema::dropIfExists('modules');

        Schema::create('modules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('tag')->default('violet');
            $table->string('badge')->nullable();           // Best Seller / Terlaris / Baru
            $table->string('level')->default('Pemula');    // Pemula / Menengah / Lanjutan
            $table->string('icon')->default('📚');
            $table->text('description');
            $table->unsignedInteger('price');
            $table->unsignedInteger('price_original');
            $table->unsignedSmallInteger('duration_hours')->default(0);
            $table->unsignedSmallInteger('video_count')->default(0);
            $table->unsignedInteger('student_count')->default(0);
            $table->string('instructor_name')->nullable();
            $table->string('instructor_role')->nullable();
            $table->decimal('rating', 2, 1)->default(0);
            $table->unsignedInteger('rating_count')->default(0);
            $table->string('thumbnail_gradient')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('cart_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('module_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('price');
            $table->timestamps();
            $table->unique(['user_id', 'module_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cart_items');
        Schema::dropIfExists('modules');
    }
};
