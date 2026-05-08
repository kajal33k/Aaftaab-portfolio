<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('songs')) {
            return;
        }

        // Check if columns don't exist before adding them
        if (!Schema::hasColumn('songs', 'youtube_video_id')) {
            Schema::table('songs', function (Blueprint $table) {
                $table->string('youtube_video_id')->nullable()->after('song_url');
                $table->string('youtube_thumbnail_url')->nullable()->after('youtube_video_id');
                $table->string('youtube_title')->nullable()->after('youtube_thumbnail_url');
            });
        }
    }

    public function down()
    {
        if (!Schema::hasTable('songs')) {
            return;
        }

        Schema::table('songs', function (Blueprint $table) {
            if (Schema::hasColumn('songs', 'youtube_video_id')) {
                $table->dropColumn(['youtube_video_id', 'youtube_thumbnail_url', 'youtube_title']);
            }
        });
    }
};
