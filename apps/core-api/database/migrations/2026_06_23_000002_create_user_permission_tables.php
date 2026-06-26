<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table): void {
            $table->id();
            $table->string('employee_no', 32)->unique();
            $table->foreignId('organization_id')->constrained();
            $table->foreignId('department_id')->nullable()->constrained();
            $table->foreignId('store_id')->nullable()->constrained();
            $table->foreignId('hospital_id')->nullable()->constrained();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('phone_encrypted')->nullable();
            $table->string('password');
            $table->string('status', 32)->default('active')->index();
            $table->timestamp('last_login_at')->nullable();
            $table->unsignedSmallInteger('failed_login_count')->default(0);
            $table->timestamp('locked_until')->nullable();
            $table->rememberToken();
            $table->unsignedBigInteger('created_by')->nullable()->index();
            $table->unsignedBigInteger('updated_by')->nullable()->index();
            $table->unsignedInteger('version')->default(1);
            $table->timestamps();
            $table->softDeletes();
            $table->index(['organization_id', 'status']);
            $table->index(['store_id', 'status']);
        });

        Schema::create('roles', function (Blueprint $table): void {
            $table->id();
            $table->string('code', 64)->unique();
            $table->string('name');
            $table->string('data_scope', 64)->default('current_organization');
            $table->string('status', 32)->default('active')->index();
            $table->unsignedBigInteger('created_by')->nullable()->index();
            $table->unsignedBigInteger('updated_by')->nullable()->index();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('permissions', function (Blueprint $table): void {
            $table->id();
            $table->string('code', 128)->unique();
            $table->string('name');
            $table->string('type', 32)->index();
            $table->string('module', 64)->index();
            $table->string('status', 32)->default('active')->index();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('user_roles', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('role_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['user_id', 'role_id']);
        });

        Schema::create('role_permissions', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('role_id')->constrained()->cascadeOnDelete();
            $table->foreignId('permission_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['role_id', 'permission_id']);
        });

        Schema::create('user_data_scopes', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('scope_type', 64)->index();
            $table->foreignId('organization_id')->nullable()->constrained();
            $table->foreignId('department_id')->nullable()->constrained();
            $table->foreignId('store_id')->nullable()->constrained();
            $table->foreignId('hospital_id')->nullable()->constrained();
            $table->string('status', 32)->default('active')->index();
            $table->timestamps();
            $table->unique(['user_id', 'scope_type', 'organization_id', 'department_id', 'store_id', 'hospital_id'], 'user_data_scopes_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_data_scopes');
        Schema::dropIfExists('role_permissions');
        Schema::dropIfExists('user_roles');
        Schema::dropIfExists('permissions');
        Schema::dropIfExists('roles');
        Schema::dropIfExists('users');
    }
};

