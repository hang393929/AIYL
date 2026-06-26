<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('organizations', function (Blueprint $table): void {
            $table->id();
            $table->string('organization_no', 32)->unique();
            $table->string('name');
            $table->string('type', 32)->default('company')->index();
            $table->foreignId('parent_id')->nullable()->constrained('organizations');
            $table->unsignedInteger('sort_order')->default(0);
            $table->string('status', 32)->default('active')->index();
            $table->unsignedBigInteger('created_by')->nullable()->index();
            $table->unsignedBigInteger('updated_by')->nullable()->index();
            $table->unsignedInteger('version')->default(1);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('departments', function (Blueprint $table): void {
            $table->id();
            $table->string('department_no', 32)->unique();
            $table->foreignId('organization_id')->constrained();
            $table->foreignId('parent_id')->nullable()->constrained('departments');
            $table->string('name');
            $table->string('status', 32)->default('active')->index();
            $table->unsignedBigInteger('created_by')->nullable()->index();
            $table->unsignedBigInteger('updated_by')->nullable()->index();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['organization_id', 'status']);
        });

        Schema::create('stores', function (Blueprint $table): void {
            $table->id();
            $table->string('store_no', 32)->unique();
            $table->foreignId('organization_id')->constrained();
            $table->string('name');
            $table->string('phone', 64)->nullable();
            $table->string('address')->nullable();
            $table->string('status', 32)->default('active')->index();
            $table->unsignedBigInteger('created_by')->nullable()->index();
            $table->unsignedBigInteger('updated_by')->nullable()->index();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['organization_id', 'status']);
        });

        Schema::create('hospitals', function (Blueprint $table): void {
            $table->id();
            $table->string('hospital_no', 32)->unique();
            $table->foreignId('organization_id')->constrained();
            $table->string('name');
            $table->string('contact_name')->nullable();
            $table->string('contact_phone_encrypted')->nullable();
            $table->string('status', 32)->default('active')->index();
            $table->unsignedBigInteger('created_by')->nullable()->index();
            $table->unsignedBigInteger('updated_by')->nullable()->index();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['organization_id', 'status']);
        });

        Schema::create('hospital_departments', function (Blueprint $table): void {
            $table->id();
            $table->string('hospital_department_no', 32)->unique();
            $table->foreignId('hospital_id')->constrained();
            $table->string('name');
            $table->string('status', 32)->default('active')->index();
            $table->unsignedBigInteger('created_by')->nullable()->index();
            $table->unsignedBigInteger('updated_by')->nullable()->index();
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['hospital_id', 'name']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hospital_departments');
        Schema::dropIfExists('hospitals');
        Schema::dropIfExists('stores');
        Schema::dropIfExists('departments');
        Schema::dropIfExists('organizations');
    }
};

