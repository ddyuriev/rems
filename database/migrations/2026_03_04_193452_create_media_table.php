<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('media', function (Blueprint $table) {
            $table->id();
            // media_type и media_id
            $table->morphs('mediable');

            $table->string('image_path');

            $table->string('title')->nullable();
            $table->text('description')->nullable();
            $table->string('alt_text')->nullable();

            $table->boolean('is_main')->default(false);
            $table->timestamps();

//            $table->unique(['media_type', 'media_id', 'is_main'], 'unique_main_photo');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('media');
    }
};
