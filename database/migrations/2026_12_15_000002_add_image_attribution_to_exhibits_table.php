<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('exhibits', function (Blueprint $table) {
            $table->string('image_credit')->nullable()->after('image_path');
            $table->string('image_source_url', 2048)->nullable()->after('image_credit');
            $table->string('image_license')->nullable()->after('image_source_url');
            $table->string('image_license_url', 2048)->nullable()->after('image_license');
        });
    }

    public function down(): void
    {
        Schema::table('exhibits', function (Blueprint $table) {
            $table->dropColumn([
                'image_credit',
                'image_source_url',
                'image_license',
                'image_license_url',
            ]);
        });
    }
};
