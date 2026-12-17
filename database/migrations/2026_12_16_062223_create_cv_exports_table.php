<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cv_exports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cv_document_id')->constrained('cv_documents')->cascadeOnDelete();
            $table->string('file_name');
            $table->timestamp('exported_at')->useCurrent();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cv_exports');
    }
};
