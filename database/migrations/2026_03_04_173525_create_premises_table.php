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
        Schema::create('premises', function (Blueprint $table) {
            $table->id();
            $table->foreignId('floor_id')->constrained()->cascadeOnDelete();
            $table->string('number');
            $table->enum('type', [
                'apartment',
                'studio',
                'penthouse',
                'commercial'
            ]);
            $table->unsignedTinyInteger('rooms_count');

            $table->decimal('total_area', 8,2);
            $table->decimal('living_area', 8,2)->nullable();
            $table->decimal('kitchen_area', 8,2)->nullable();

            $table->enum('status', [
                'available',
                'reserved',
                'sold',
                'not_for_sale'
            ]);

            $table->decimal('base_price', 12,2);
            $table->decimal('discounted_price', 12,2)->nullable();
            $table->decimal('price_per_meter', 12,2)->nullable();

            $table->string('layout_image')->nullable();
            $table->json('features')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('premises');
    }
};
