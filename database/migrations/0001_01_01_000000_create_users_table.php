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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string("userToken")->unique()->comment("User Token");
            $table->string("roleToken")->comment("Role Token");
            $table->foreign("roleToken")->references("roleToken")->on("user_roles")->onDelete("cascade")->onUpdate("cascade");
            $table->string('name')->comment("First Name");
            $table->string("lastName")->comment("Last Name");
            $table->string("username")->unique()->nullable()->comment("Username");
            $table->string("pp")->default("default.png")->comment("Profile Picture");
            $table->string('email')->unique()->comment("Email");
            $table->string("phone")->comment("Phone");
            $table->timestamp('email_verified_at')->nullable()->comment("Email Verified At");
            $table->string('password')->comment("Password");
            $table->string("verificationCode")->nullable()->comment("Verification Code");
            $table->timestamp("verificationCodeExpiredAt")->nullable()->comment("Verification Code Expired At");
            $table->string("forgotPasswordCode")->nullable()->comment("Forgot Password Code");
            $table->timestamp("forgotPasswordCodeExpiredAt")->nullable()->comment("Forgot Password Code Expired At");
            $table->rememberToken()->comment("Remember Token");
            $table->integer("verified")->default(0)->comment("0: Not Verified, 1: Verified");
            $table->integer("status")->default(1)->comment("1: Active, 0: Inactive");
            $table->timestamps();
            $table->softDeletes()->comment("Deleted At");
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
