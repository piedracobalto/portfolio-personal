<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('writings', function (Blueprint $table) {
            $table->foreignUlid('subcategory_id')->nullable()->constrained('subcategories')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('writings', function (Blueprint $table) {
            $table->dropConstrainedForeignId('subcategory_id');
        });
    }
};
