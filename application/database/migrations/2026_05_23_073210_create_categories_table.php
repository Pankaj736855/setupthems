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
        Schema::create('categories', function (Blueprint $table) {

            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->bigInteger('parent_id')->default(0);
            $table->string('display_img')->nullable();
            $table->string('display_img_alt')->nullable();
            $table->string('bc_img')->nullable();
            $table->string('bc_img_alt')->nullable();
            $table->tinyInteger('cat_status')->default(1);
            $table->string('status_tags')->nullable();
            $table->integer('short_order')->default(0);
            $table->tinyInteger('header_status')->default(1);
            $table->text('short_content')->nullable();
            $table->longText('long_content')->nullable();
            $table->string('meta_title')->nullable();
            $table->text('meta_keyword')->nullable();
            $table->text('meta_desc')->nullable();
            $table->longText('head_codes')->nullable();
            $table->longText('body_codes')->nullable();
            $table->string('redirect_url')->nullable();
            $table->string('redirect_type')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
