<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('static_page_contents', function (Blueprint $table) {
            $table->id();
            $table->string('page_key', 100)->unique();
            $table->string('title');
            $table->text('meta_description')->nullable();
            $table->string('hero_title')->nullable();
            $table->text('hero_subtitle')->nullable();
            $table->string('hero_image')->nullable();
            $table->json('content_sections')->nullable();
            $table->text('seo_keywords')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            
            $table->index('page_key');
            $table->index('is_active');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('static_page_contents');
    }
};
