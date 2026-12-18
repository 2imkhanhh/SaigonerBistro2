<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('menu_sections', function (Blueprint $table) {
            $table->id();
            $table->string('tab_key')->index();
            $table->string('title');
            $table->string('badge_price')->nullable();
            $table->string('header_note')->nullable();
            $table->unsignedTinyInteger('column_span')->default(6);
            $table->json('extra_data')->nullable();
            $table->string('side_image_path')->nullable();
            $table->string('side_image_position')->default('right');
            $table->string('side_caption_title')->nullable();
            $table->string('side_caption_text')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('menu_sections');
    }
};

