<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('event_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('age_groups', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->unsignedTinyInteger('min_age')->nullable();
            $table->unsignedTinyInteger('max_age')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('partners', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('whatsapp_number', 20)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('gifts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('partner_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description');
            $table->unsignedBigInteger('price');
            $table->string('image_path')->nullable();
            $table->string('stock_status')->default('available');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->index(['is_active', 'price']);
        });

        Schema::create('event_category_gift', function (Blueprint $table) {
            $table->foreignId('gift_id')->constrained()->cascadeOnDelete();
            $table->foreignId('event_category_id')->constrained()->cascadeOnDelete();
            $table->primary(['gift_id', 'event_category_id']);
        });

        Schema::create('age_group_gift', function (Blueprint $table) {
            $table->foreignId('gift_id')->constrained()->cascadeOnDelete();
            $table->foreignId('age_group_id')->constrained()->cascadeOnDelete();
            $table->primary(['gift_id', 'age_group_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('age_group_gift');
        Schema::dropIfExists('event_category_gift');
        Schema::dropIfExists('gifts');
        Schema::dropIfExists('partners');
        Schema::dropIfExists('age_groups');
        Schema::dropIfExists('event_categories');
    }
};
