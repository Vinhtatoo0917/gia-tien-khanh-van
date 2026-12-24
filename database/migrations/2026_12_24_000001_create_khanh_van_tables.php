<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->longText('value')->nullable();
            $table->string('group')->default('general');
            $table->timestamps();
        });

        Schema::create('service_tiers', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('label')->nullable();
            $table->string('price_text')->nullable();
            $table->json('items')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('slug')->unique();
            $table->string('title');
            $table->string('tone')->nullable();
            $table->string('tone_key')->default('crimson'); // crimson | pink | cream
            $table->string('price_text')->nullable();
            $table->text('description')->nullable();
            $table->json('specs')->nullable();
            $table->json('includes')->nullable();
            $table->foreignId('service_tier_id')->nullable()->constrained()->nullOnDelete();
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('product_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->string('url');
            $table->string('public_id')->nullable();
            $table->string('caption')->nullable();
            $table->integer('original_size_kb')->nullable();
            $table->integer('compressed_size_kb')->nullable();
            $table->boolean('is_primary')->default(false);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('album_media', function (Blueprint $table) {
            $table->id();
            $table->string('section')->default('scrapbook'); // hero | scrapbook | mosaic
            $table->string('album_key')->default('all'); // ngoctai | myduyen | other
            $table->string('caption')->nullable();
            $table->string('url');
            $table->string('public_id')->nullable();
            $table->integer('original_size_kb')->nullable();
            $table->integer('compressed_size_kb')->nullable();
            $table->boolean('is_wide')->default(false);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('leads', function (Blueprint $table) {
            $table->id();
            $table->string('couple_name');
            $table->string('phone');
            $table->date('wedding_date')->nullable();
            $table->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $table->string('package_name')->nullable();
            $table->text('notes')->nullable();
            $table->string('status')->default('pending'); // pending | contacted | booked
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('leads');
        Schema::dropIfExists('album_media');
        Schema::dropIfExists('product_images');
        Schema::dropIfExists('products');
        Schema::dropIfExists('service_tiers');
        Schema::dropIfExists('site_settings');
    }
};
