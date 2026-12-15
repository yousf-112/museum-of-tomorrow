<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('exhibits', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('category', 100);
            $table->string('summary');
            $table->text('story');
            $table->text('evolution');
            $table->text('importance');
            $table->string('image_path')->nullable();
            $table->string('exhibit_type', 30)->default('historical')->index();
            $table->timestamps();

            $table->index('category');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exhibits');
    }
};
