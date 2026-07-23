<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('modules', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('category');
            $table->string('tag');           // untuk warna badge (violet/teal/pink/amber)
            $table->string('icon');          // emoji
            $table->text('description');
            $table->unsignedInteger('price');         // harga setelah diskon
            $table->unsignedInteger('price_original'); // harga asli
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('modules');
    }
};
