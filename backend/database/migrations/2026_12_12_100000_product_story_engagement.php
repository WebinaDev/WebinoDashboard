<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * «کلاسیک» story viewer — likes + comments per story (reference: story-bottom-bar
 * with like-button/comment-button and counters).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_story_likes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->index();
            $table->foreignId('product_story_id')->constrained('product_stories')->cascadeOnDelete();
            // Either a signed-in user or an anonymous browser key (guest likes allowed, one per identity).
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('visitor_key', 64)->nullable();
            $table->timestamps();

            $table->unique(['product_story_id', 'user_id']);
            $table->unique(['product_story_id', 'visitor_key']);
            $table->index(['tenant_id', 'product_story_id']);
        });

        Schema::create('product_story_comments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->index();
            $table->foreignId('product_story_id')->constrained('product_stories')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('author_name', 80);
            $table->text('body');
            $table->string('status', 20)->default('approved');
            $table->timestamps();

            $table->index(['product_story_id', 'status']);
        });

        Schema::table('product_stories', function (Blueprint $table) {
            if (! Schema::hasColumn('product_stories', 'like_count')) {
                $table->unsignedInteger('like_count')->default(0);
            }
            if (! Schema::hasColumn('product_stories', 'comment_count')) {
                $table->unsignedInteger('comment_count')->default(0);
            }
        });
    }

    public function down(): void
    {
        Schema::table('product_stories', function (Blueprint $table) {
            if (Schema::hasColumn('product_stories', 'like_count')) {
                $table->dropColumn('like_count');
            }
            if (Schema::hasColumn('product_stories', 'comment_count')) {
                $table->dropColumn('comment_count');
            }
        });
        Schema::dropIfExists('product_story_comments');
        Schema::dropIfExists('product_story_likes');
    }
};
