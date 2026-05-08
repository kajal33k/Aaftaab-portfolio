<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('video_analytics', function (Blueprint $table) {
            $table->id();
            $table->foreignId('youtube_video_id')->nullable()->constrained()->cascadeOnDelete();
            $table->foreignId('youtube_channel_id')->constrained()->cascadeOnDelete();
            $table->date('metric_date')->index();
            $table->unsignedBigInteger('views')->default(0);
            $table->unsignedBigInteger('estimated_minutes_watched')->default(0);
            $table->unsignedBigInteger('likes')->default(0);
            $table->unsignedBigInteger('comments')->default(0);
            $table->unsignedBigInteger('subscribers_gained')->default(0);
            $table->decimal('average_view_duration', 10, 2)->default(0);
            $table->decimal('engagement_rate', 8, 4)->default(0);
            $table->json('traffic_sources')->nullable();
            $table->json('raw_payload')->nullable();
            $table->timestamps();

            $table->unique(['youtube_video_id', 'metric_date']);
            $table->index(['youtube_channel_id', 'metric_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('video_analytics');
    }
};
