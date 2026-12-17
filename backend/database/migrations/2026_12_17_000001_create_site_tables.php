<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('games', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('title');
            $table->string('theme')->default('night');
            $table->unsignedInteger('sort')->default(0);
            $table->boolean('is_published')->default(true);
            $table->json('tagline')->nullable();
            $table->json('summary')->nullable();
            $table->json('description')->nullable();
            $table->json('genre')->nullable();
            $table->json('release_label')->nullable();
            $table->string('platforms')->nullable();
            $table->string('publisher')->nullable();
            $table->string('steam_url')->nullable();
            $table->string('itch_url')->nullable();
            $table->string('discord_url')->nullable();
            $table->string('logo')->nullable();
            $table->string('cover')->nullable();
            $table->string('hero_image')->nullable();
            $table->string('hero_video')->nullable();
            $table->json('screenshots')->nullable();
            $table->json('loops')->nullable();
            $table->json('features')->nullable();
            $table->json('highlights_title')->nullable();
            $table->json('highlights')->nullable();
            $table->json('facts')->nullable();
            $table->string('presskit')->nullable();
            $table->timestamps();
        });

        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->foreignId('game_id')->nullable()->constrained()->nullOnDelete();
            $table->json('title');
            $table->json('excerpt')->nullable();
            $table->json('body')->nullable();
            $table->string('cover')->nullable();
            $table->timestamp('published_at')->nullable()->index();
            $table->timestamp('notified_at')->nullable();
            $table->timestamps();
        });

        Schema::create('studio_profiles', function (Blueprint $table) {
            $table->id();
            $table->json('hero_title')->nullable();
            $table->json('hero_text')->nullable();
            $table->string('founder_name')->nullable();
            $table->json('founder_role')->nullable();
            $table->json('founder_bio')->nullable();
            $table->string('founder_photo')->nullable();
            $table->json('founder_facts')->nullable();
            $table->json('ticker')->nullable();
            $table->timestamps();
        });

        Schema::create('social_links', function (Blueprint $table) {
            $table->id();
            $table->string('platform');
            $table->string('label');
            $table->string('url');
            $table->unsignedInteger('sort')->default(0);
            $table->boolean('is_visible')->default(true);
            $table->timestamps();
        });

        Schema::create('contact_messages', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email');
            $table->string('topic');
            $table->text('message');
            $table->string('locale', 5);
            $table->string('ip', 45)->nullable();
            $table->string('user_agent')->nullable();
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
        });

        Schema::create('subscribers', function (Blueprint $table) {
            $table->id();
            $table->string('email')->unique();
            $table->string('locale', 5);
            $table->string('token', 64)->unique();
            $table->string('source')->nullable();
            $table->timestamp('confirmed_at')->nullable();
            $table->timestamp('unsubscribed_at')->nullable();
            $table->string('ip', 45)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('subscribers');
        Schema::dropIfExists('contact_messages');
        Schema::dropIfExists('social_links');
        Schema::dropIfExists('studio_profiles');
        Schema::dropIfExists('posts');
        Schema::dropIfExists('games');
    }
};
