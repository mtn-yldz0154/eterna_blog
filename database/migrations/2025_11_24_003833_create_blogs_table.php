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
        Schema::create('blogs', function (Blueprint $table) {
            $table->id();
            $table->string("blogToken")->unique()->comment("Blog Token");
            $table->string("writerToken")->comment("Writer Token");
            $table->foreign("writerToken")->references("userToken")->on("users")->onDelete("cascade")->onUpdate("cascade");
            $table->string("blogTitle")->comment("Blog Title");
            $table->text("blogContent")->comment("Blog Content");   
            $table->string("blogImage")->comment("Blog Image");
            $table->string("blogSlug")->comment("Blog Slug");
            $table->timestamp("blogPublishedAt")->nullable()->comment("Blog Published At");
            $table->integer("status")->default(0)->comment("1: Active(Published), 0: Inactive(Draft), 2: Archived(Deleted)");
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('blogs');
    }
};
