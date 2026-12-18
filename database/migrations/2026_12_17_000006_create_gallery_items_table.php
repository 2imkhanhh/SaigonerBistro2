<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gallery_items', function (Blueprint $table) {
            $table->id();
            $table->string('placement')->index();
            $table->string('title')->nullable();
            $table->string('subtitle')->nullable();
            $table->string('caption')->nullable();
            $table->string('image_path');
            $table->string('alt_text')->nullable();
            $table->string('card_size')->default('portrait');
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gallery_items');
    }
};

