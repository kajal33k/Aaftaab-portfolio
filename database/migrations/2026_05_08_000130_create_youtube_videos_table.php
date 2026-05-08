<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('youtube_videos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('youtube_channel_id')->constrained()->cascadeOnDelete();
            $table->string('video_id')->unique();
            $table->string('title')->index();
            $table->longText('description')->nullable();
            $table->json('tags')->nullable();
            $table->string('category_id')->nullable()->index();
            $table->timestamp('published_at')->nullable()->index();
            $table->string('duration')->nullable();
            $table->unsignedInteger('duration_seconds')->nullable();
            $table->string('default_language', 16)->nullable();
            $table->boolean('has_captions')->default(false);
            $table->json('thumbnail_urls')->nullable();
            $table->unsignedBigInteger('view_count')->default(0);
            $table->unsignedBigInteger('like_count')->default(0);
            $table->unsignedBigInteger('comment_count')->default(0);
            $table->string('privacy_status')->nullable()->index();
            $table->boolean('embeddable')->default(false);
            $table->json('topic_categories')->nullable();
            $table->json('region_restrictions')->nullable();
            $table->string('live_broadcast_content')->nullable()->index();
            $table->string('video_url');
            $table->boolean('is_short')->default(false)->index();
            $table->json('raw_payload')->nullable();
            $table->timestamp('last_synced_at')->nullable();
            $table->timestamps();

            $table->index(['youtube_channel_id', 'published_at']);
            $table->index(['youtube_channel_id', 'is_short']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('youtube_videos');
    }
};
