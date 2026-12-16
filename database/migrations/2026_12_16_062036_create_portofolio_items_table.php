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
        Schema::create('portofolio_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->CascadeOnDelete();
            $table->foreignId('portofolio_category_id')->constrained('portofolio_categories')->CascadeOnDelete();
            $table->string('title');
            $table->string('organization')->nullable();
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->boolean('is_current')->default(false);
            $table->text('short_description')->nullable();
            $table->text('full_description')->nullable();
            $table->json('extra_attributes')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(false);
            $table->timestamps();

            $table->index(['user_id', 'portofolio_category_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('portofolio_items');
    }
};
