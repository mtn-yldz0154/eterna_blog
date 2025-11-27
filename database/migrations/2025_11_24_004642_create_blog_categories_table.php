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
        Schema::create('blog_categories', function (Blueprint $table) {
            $table->id();
            $table->string("blogCategoryToken")->unique()->comment("Blog Category Token");
            $table->string("blogToken")->comment("Blog Token");
            $table->foreign("blogToken")->references("blogToken")->on("blogs")->onDelete("cascade")->onUpdate("cascade");
            $table->string("categoryToken")->comment("Category Token");
            $table->foreign("categoryToken")->references("categoryToken")->on("categories")->onDelete("cascade")->onUpdate("cascade");
            $table->integer("status")->default(1)->comment("1: Active, 0: Inactive");
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('blog_categories');
    }
};
