<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // The hosting company a visit came through; empty for home, office and phone networks.
        Schema::table('visits', fn (Blueprint $table) => $table->string('hosting', 80)->nullable());
    }

    public function down(): void
    {
        Schema::table('visits', fn (Blueprint $table) => $table->dropColumn('hosting'));
    }
};
