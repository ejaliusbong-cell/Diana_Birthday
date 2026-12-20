<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('media_assets', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->enum('kind', ['photo', 'video', 'ring']);
            $table->string('title');
            $table->text('alt_text')->nullable();
            $table->string('path')->nullable();
            $table->string('mime_type')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_published')->default(false);
            $table->text('source_url')->nullable();
            $table->string('license')->nullable();
            $table->timestamps();
            $table->index(['kind', 'is_published', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('media_assets');
    }
};
