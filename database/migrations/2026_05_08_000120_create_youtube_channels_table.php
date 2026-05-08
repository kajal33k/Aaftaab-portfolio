<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('youtube_channels', function (Blueprint $table) {
            $table->id();
            $table->foreignId('youtube_account_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('channel_id')->unique();
            $table->string('title')->index();
            $table->string('handle')->nullable()->index();
            $table->text('description')->nullable();
            $table->string('country', 8)->nullable();
            $table->text('keywords')->nullable();
            $table->string('profile_image_url')->nullable();
            $table->string('banner_image_url')->nullable();
            $table->string('upload_playlist_id')->nullable()->index();
            $table->unsignedBigInteger('subscriber_count')->default(0);
            $table->unsignedBigInteger('view_count')->default(0);
            $table->unsignedBigInteger('video_count')->default(0);
            $table->json('raw_payload')->nullable();
            $table->timestamp('last_synced_at')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'last_synced_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('youtube_channels');
    }
};
