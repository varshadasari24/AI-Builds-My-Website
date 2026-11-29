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
        Schema::create('website_sections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('website_id')->constrained()->cascadeOnDelete();
            $table->string('section_type'); // hero, about, services, pricing, gallery, testimonials, contact, location, footer
            $table->integer('order_index')->default(0);
            $table->boolean('is_visible')->default(true);
            $table->string('title')->nullable();
            $table->text('subtitle')->nullable();
            $table->json('content'); // structured validated content payload
            $table->text('regeneration_prompt')->nullable();
            $table->timestamps();

            $table->index(['website_id', 'order_index']);
            $table->index(['website_id', 'section_type']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('website_sections');
    }
};
