<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Cookie-free visit counting. No IP addresses or user agents are stored:
        // "visitor" is a hash with a salt that changes every day, so a person cannot be followed across days.
        Schema::create('page_views', function (Blueprint $table) {
            $table->id();
            $table->date('day')->index();
            $table->string('path', 255)->index();
            $table->string('referrer_host', 120)->nullable()->index();
            $table->string('source', 60)->nullable();
            $table->string('locale', 5)->nullable();
            $table->string('device', 10)->nullable();
            $table->char('visitor', 16);
            $table->timestamp('created_at')->useCurrent();
            $table->index(['day', 'visitor']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('page_views');
    }
};
