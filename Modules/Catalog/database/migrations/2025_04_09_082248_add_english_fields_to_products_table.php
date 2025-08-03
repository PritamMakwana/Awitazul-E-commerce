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
        Schema::table('products', function (Blueprint $table) {
            $table->string('en_title')->nullable()->after('meta_keywords');
            $table->string('en_slug')->nullable()->after('en_title');
            $table->text('en_description')->nullable()->after('en_slug');
            $table->string('en_short_description')->nullable()->after('en_description');
            $table->string('en_pdf_file')->nullable()->after('en_short_description');
            $table->string('en_video')->nullable()->after('en_pdf_file');
            $table->string('en_meta_title')->nullable()->after('en_video');
            $table->text('en_meta_description')->nullable()->after('en_meta_title');
            $table->string('en_meta_keywords')->nullable()->after('en_meta_description');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn([
                'en_title',
                'en_description',
                'en_short_description',
                'en_pdf_file',
                'en_video',
                'en_meta_title',
                'en_meta_description',
                'en_meta_keywords'
            ]);
        });
    }
};
