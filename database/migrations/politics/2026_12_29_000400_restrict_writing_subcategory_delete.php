<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('writings', function (Blueprint $table) {
            $table->dropForeign(['subcategory_id']);
            $table->foreign('subcategory_id')->references('id')->on('subcategories')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('writings', function (Blueprint $table) {
            $table->dropForeign(['subcategory_id']);
            $table->foreign('subcategory_id')->references('id')->on('subcategories')->nullOnDelete();
        });
    }
};
