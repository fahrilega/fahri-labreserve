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
    Schema::create('lab_images', function (Blueprint $table) {
        $table->id();
        $table->foreignId('lab_id')->constrained('labs')->onDelete('cascade');
        $table->string('image_path');
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('lab_images');
}
};
