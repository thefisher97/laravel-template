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
        Schema::create('login_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('status'); // 'success' or 'failed'
            $table->string('ip_address')->nullable();
            $table->text('user_agent')->nullable();
            
            // Persistent Signals (Fingerprinting)
            $table->string('browser_platform')->nullable();
            $table->string('browser_timezone')->nullable();
            $table->string('browser_language')->nullable();
            $table->string('screen_resolution')->nullable();
            
            $table->timestamp('created_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('login_histories');
    }
};
