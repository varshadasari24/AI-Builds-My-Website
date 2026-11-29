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
        Schema::create('business_facts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_id')->constrained()->cascadeOnDelete();
            $table->foreignId('source_id')->nullable()->constrained('sources')->nullOnDelete();
            $table->string('category'); // general, contact, location, hours, service, product, pricing, review, team
            $table->string('fact_name');
            $table->text('fact_value');
            $table->string('source_reference')->nullable();
            $table->string('verification_status')->default('unverified'); // verified, unverified, conflicting, requires_user_confirmation
            $table->string('conflict_group_id')->nullable();
            $table->decimal('confidence_score', 3, 2)->nullable();
            $table->timestamp('user_confirmed_at')->nullable();
            $table->timestamps();

            $table->index(['business_id', 'verification_status']);
            $table->index('conflict_group_id');
            $table->index(['business_id', 'fact_name']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('business_facts');
    }
};
