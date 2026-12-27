<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('downloadable_project', function (Blueprint $table) {
            $table->foreignUlid('downloadable_id')->constrained('downloadables')->cascadeOnDelete();
            $table->foreignUlid('project_id')->constrained('projects')->cascadeOnDelete();
            $table->unsignedSmallInteger('sort_order')->default(0);

            $table->primary(['downloadable_id', 'project_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('downloadable_project');
    }
};
