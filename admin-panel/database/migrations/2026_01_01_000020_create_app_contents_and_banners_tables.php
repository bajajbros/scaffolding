<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. App Dynamic Contents & Legal Policies Table
        Schema::create('app_contents', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique(); // e.g. terms_and_conditions, privacy_policy, about_us, support_phone, support_email, announcement_bar
            $table->string('title');
            $table->longText('content')->nullable();
            $table->string('category')->default('General'); // Legal, Support, Announcement, FAQ
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // 2. App Home Banners Table
        Schema::create('app_banners', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('subtitle')->nullable();
            $table->text('image_url');
            $table->string('target_screen')->default('Home'); // Home, Rental, Sale, Support, External
            $table->string('action_url')->nullable();
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('app_banners');
        Schema::dropIfExists('app_contents');
    }
};
