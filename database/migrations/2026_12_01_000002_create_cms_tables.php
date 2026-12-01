<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('inquiries', function (Blueprint $table) {
            $table->text('admin_notes')->nullable()->after('status');
        });

        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->string('slug')->unique();
            $table->string('code', 10);
            $table->string('title');
            $table->string('short_title');
            $table->string('icon', 50);
            $table->string('image');
            $table->string('fallback_image');
            $table->string('image_alt');
            $table->text('tagline');
            $table->string('badge');
            $table->string('seo_title');
            $table->text('seo_description');
            $table->json('highlights');
            $table->json('deliverables');
            $table->json('faqs');
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('sectors', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->string('slug')->unique();
            $table->string('name');
            $table->text('description');
            $table->string('icon', 50);
            $table->string('kpi_focus');
            $table->string('image');
            $table->string('fallback_image');
            $table->string('seo_title');
            $table->text('seo_description');
            $table->json('pain_points');
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('title');
            $table->string('category', 80)->default('Cloud Accounting');
            $table->text('excerpt');
            $table->longText('body');
            $table->string('seo_title');
            $table->text('seo_description');
            $table->unsignedInteger('read_minutes')->default(4);
            $table->boolean('is_published')->default(true);
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
        });

        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('site_settings');
        Schema::dropIfExists('posts');
        Schema::dropIfExists('sectors');
        Schema::dropIfExists('services');

        Schema::table('inquiries', function (Blueprint $table) {
            $table->dropColumn('admin_notes');
        });
    }
};
