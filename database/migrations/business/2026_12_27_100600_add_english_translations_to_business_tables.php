<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('profiles', function (Blueprint $table) {
            $table->string('headline_en')->nullable();
            $table->text('summary_en')->nullable();
        });

        Schema::table('profile_blocks', function (Blueprint $table) {
            $table->string('kicker_en', 60)->nullable();
            $table->string('title_en')->nullable();
            $table->text('body_en')->nullable();
        });

        Schema::table('projects', function (Blueprint $table) {
            $table->string('title_en')->nullable();
            $table->text('summary_en')->nullable();
            $table->text('body_en')->nullable();
            $table->string('role_en')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('profiles', function (Blueprint $table) {
            $table->dropColumn(['headline_en', 'summary_en']);
        });

        Schema::table('profile_blocks', function (Blueprint $table) {
            $table->dropColumn(['kicker_en', 'title_en', 'body_en']);
        });

        Schema::table('projects', function (Blueprint $table) {
            $table->dropColumn(['title_en', 'summary_en', 'body_en', 'role_en']);
        });
    }
};
