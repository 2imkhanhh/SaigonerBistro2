<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('page_blocks', function (Blueprint $table) {
            $table->id();
            $table->string('page_slug')->index();
            $table->string('block_key');
            $table->string('title')->nullable();
            $table->text('subtitle')->nullable();
            $table->longText('body')->nullable();
            $table->string('image_path')->nullable();
            $table->json('meta')->nullable();
            $table->timestamps();

            $table->unique(['page_slug', 'block_key']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('page_blocks');
    }
};

