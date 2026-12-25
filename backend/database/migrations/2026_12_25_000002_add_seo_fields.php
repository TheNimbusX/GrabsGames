<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('games', function (Blueprint $table) {
            $table->json('seo_title')->nullable();
            $table->json('seo_description')->nullable();
            $table->json('faq')->nullable();
        });
        Schema::table('studio_profiles', function (Blueprint $table) {
            $table->string('verify_google')->nullable();
            $table->string('verify_yandex')->nullable();
            $table->string('verify_bing')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('games', fn (Blueprint $table) => $table->dropColumn(['seo_title', 'seo_description', 'faq']));
        Schema::table('studio_profiles', fn (Blueprint $table) => $table->dropColumn(['verify_google', 'verify_yandex', 'verify_bing']));
    }
};
