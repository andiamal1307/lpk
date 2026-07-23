<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('modules', function (Blueprint $table) {
            $table->string('badge')->nullable()->after('tag');         // 'Best Seller', 'Terlaris', 'Baru', null
            $table->string('level')->default('Pemula')->after('badge'); // Pemula / Menengah / Lanjutan
            $table->unsignedSmallInteger('duration_hours')->default(0)->after('level');
            $table->unsignedSmallInteger('video_count')->default(0)->after('duration_hours');
            $table->unsignedInteger('student_count')->default(0)->after('video_count');
            $table->string('instructor_name')->nullable()->after('student_count');
            $table->string('instructor_role')->nullable()->after('instructor_name');
            $table->decimal('rating', 2, 1)->default(0)->after('instructor_role');
            $table->unsignedInteger('rating_count')->default(0)->after('rating');
            // gradient CSS untuk thumbnail card
            $table->string('thumbnail_gradient')->nullable()->after('rating_count');
        });
    }

    public function down(): void
    {
        Schema::table('modules', function (Blueprint $table) {
            $table->dropColumn([
                'badge','level','duration_hours','video_count','student_count',
                'instructor_name','instructor_role','rating','rating_count','thumbnail_gradient',
            ]);
        });
    }
};
