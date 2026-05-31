<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('study_notes', function (Blueprint $table) {
            $table->longText('image_data')->nullable()->after('memo');
        });
    }

    public function down(): void
    {
        Schema::table('study_notes', function (Blueprint $table) {
            $table->dropColumn('image_data');
        });
    }
};
