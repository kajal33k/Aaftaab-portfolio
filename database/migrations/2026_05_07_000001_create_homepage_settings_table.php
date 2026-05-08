<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('home_page_settings', function (Blueprint $table) {
            $table->id();
            $table->string('hero_name')->nullable();
            $table->string('hero_highlight')->nullable();
            $table->string('hero_tagline')->nullable();
            $table->text('hero_description')->nullable();
            $table->string('subscribers')->nullable();
            $table->string('total_views')->nullable();
            $table->string('total_songs')->nullable();
            $table->string('youtube_url')->nullable();
            $table->string('spotify_url')->nullable();
            $table->string('latest_release_url')->nullable();
            $table->string('notify_url')->nullable();
            $table->string('upcoming_title')->nullable();
            $table->string('upcoming_subtitle')->nullable();
            $table->string('about_title')->nullable();
            $table->text('about_text')->nullable();
            $table->string('listen_title')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('home_page_settings');
    }
};
