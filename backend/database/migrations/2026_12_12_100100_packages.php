<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('packages')) {
            Schema::create('packages', function (Blueprint $table) {
                $table->id();
                $table->foreignId('tenant_id')->constrained()->cascadeOnDelete();
                $table->string('title');
                $table->string('slug', 190)->nullable();
                $table->string('desktop_image')->nullable();
                $table->string('mobile_image')->nullable();
                $table->string('header_image')->nullable();
                // none | percentage | fixed | total — the reference package post meta.
                $table->string('discount_type', 16)->default('none');
                $table->unsignedBigInteger('discount_value')->default(0);
                $table->timestamp('timer_ends_at')->nullable();
                $table->string('cta_label', 120)->nullable();
                $table->unsignedInteger('sort_order')->default(0);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
                $table->unique(['tenant_id', 'slug']);
                $table->index(['tenant_id', 'is_active', 'sort_order']);
            });
        }

        if (! Schema::hasTable('package_items')) {
            Schema::create('package_items', function (Blueprint $table) {
                $table->id();
                $table->foreignId('package_id')->constrained('packages')->cascadeOnDelete();
                $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
                $table->foreignId('product_variant_id')->nullable()->constrained('product_variants')->nullOnDelete();
                $table->unsignedInteger('qty')->default(1);
                // Hotspot coordinates on the package image, percent (0–100).
                $table->decimal('point_x', 5, 2)->nullable();
                $table->decimal('point_y', 5, 2)->nullable();
                $table->timestamps();
                $table->index(['package_id', 'product_id']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('package_items');
        Schema::dropIfExists('packages');
    }
};
