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
        Schema::create('item_variants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('item_id')->constrained('items')->cascadeOnDelete();
            $table->string('name'); // Small / Medium / Large ...
            $table->decimal('price_delta', 10, 2)->default(0);
            $table->string('sku')->nullable();
            $table->boolean('is_default')->default(false);
            $table->unsignedInteger('sort')->default(0)->index();
            $table->timestamps();

            $table->unique(['item_id', 'name']); // لا تتكرر نفس التسمية لنفس الصنف
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('item_variants');
    }
};
