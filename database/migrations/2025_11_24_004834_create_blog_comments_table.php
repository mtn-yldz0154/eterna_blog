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
        Schema::create('blog_comments', function (Blueprint $table) {
            $table->id();
            $table->string("commentToken")->unique()->comment("Comment Token");
            $table->string("blogToken")->comment("Blog Token");
            $table->foreign("blogToken")->references("blogToken")->on("blogs")->onDelete("cascade")->onUpdate("cascade");
            $table->string("commenterToken")->comment("Commenter Token");
            $table->foreign("commenterToken")->references("userToken")->on("users")->onDelete("cascade")->onUpdate("cascade");
            $table->text("commentContent")->comment("Comment Content");
            $table->integer("status")->default(1)->comment("1: Active, 0: Inactive");
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('blog_comments');
    }
};
