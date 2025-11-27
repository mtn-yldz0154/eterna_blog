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
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->string("notificationToken")->unique()->comment("Token");
            $table->string("userToken")->comment("User Token");
            $table->foreign("userToken")->references("userToken")->on("users")->onDelete("cascade")->onUpdate("cascade");
            $table->string("title")->comment("Title");
            $table->text("content")->comment("Content");
            $table->string("type")->comment("Type: comment.created, comment.approved");
            $table->integer("status")->default(0)->comment("0: Unread, 1: Read, 2: Deleted");
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};
