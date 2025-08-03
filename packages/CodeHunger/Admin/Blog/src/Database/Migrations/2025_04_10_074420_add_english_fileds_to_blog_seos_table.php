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
        Schema::table('blog_seos', function (Blueprint $table) {
            $table->string('en_title')->nullable()->after('keywords');
            $table->text('en_description')->nullable()->after('en_title');
            $table->text('en_keywords')->nullable()->after('en_description');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('blog_seos', function (Blueprint $table) {
            $table->dropColumn([
                'en_title',
                'en_description',
                'en_keywords',
            ]);
        });
    }
};
