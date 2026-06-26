<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('api_tokens', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('token_hash', 64)->unique();
            $table->string('name', 64)->default('admin-web');
            $table->timestamp('last_used_at')->nullable();
            $table->timestamp('expires_at')->nullable()->index();
            $table->timestamps();
        });

        Schema::create('login_logs', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained();
            $table->string('email')->index();
            $table->string('ip', 64)->nullable();
            $table->string('user_agent')->nullable();
            $table->boolean('success')->index();
            $table->string('failure_reason')->nullable();
            $table->timestamp('logged_at')->index();
            $table->timestamps();
        });

        Schema::create('operation_logs', function (Blueprint $table): void {
            $table->id();
            $table->string('request_id', 64)->index();
            $table->foreignId('user_id')->nullable()->constrained();
            $table->string('method', 16);
            $table->string('path');
            $table->string('ip', 64)->nullable();
            $table->unsignedSmallInteger('status_code')->nullable()->index();
            $table->unsignedInteger('duration_ms')->default(0);
            $table->json('metadata')->nullable();
            $table->timestamp('operated_at')->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('operation_logs');
        Schema::dropIfExists('login_logs');
        Schema::dropIfExists('api_tokens');
    }
};

