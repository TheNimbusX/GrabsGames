<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // One row per visit (a visitor's page views with gaps under 30 minutes).
        // Still no IP addresses, user agents or cookies: the IP is only used to look up the city and is then dropped.
        Schema::create('visits', function (Blueprint $table) {
            $table->id();
            $table->char('visitor', 16);
            $table->date('day')->index();
            $table->timestamp('started_at')->index();
            $table->timestamp('last_seen_at')->index();
            $table->char('country', 2)->nullable()->index();
            $table->string('region', 80)->nullable();
            $table->string('city', 80)->nullable();
            $table->string('device', 10)->nullable();
            $table->string('browser', 20)->nullable();
            $table->string('os', 20)->nullable();
            $table->string('locale', 5)->nullable();
            $table->string('referrer_host', 120)->nullable();
            $table->string('source', 60)->nullable();
            $table->string('entry_path', 255);
            $table->string('exit_path', 255);
            $table->unsignedInteger('views')->default(1);
            $table->unsignedInteger('seconds')->default(0);
            $table->json('clicks')->nullable();
            $table->boolean('is_own')->default(false)->index();
            $table->index(['visitor', 'last_seen_at']);
        });

        Schema::table('page_views', function (Blueprint $table) {
            $table->foreignId('visit_id')->nullable()->index();
            $table->unsignedInteger('seconds')->default(0);
        });
    }

    public function down(): void
    {
        Schema::table('page_views', function (Blueprint $table) {
            $table->dropIndex(['visit_id']);
            $table->dropColumn(['visit_id', 'seconds']);
        });
        Schema::dropIfExists('visits');
    }
};
