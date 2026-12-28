<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('profiles', function (Blueprint $table) {
            $table->string('footer_heading')->nullable();
            $table->string('footer_heading_en')->nullable();
            $table->text('footer_text')->nullable();
            $table->text('footer_text_en')->nullable();
            $table->text('footer_tagline')->nullable();
            $table->text('footer_tagline_en')->nullable();
            $table->string('contact_email')->nullable();
            $table->string('contact_github_url')->nullable();
            $table->string('contact_linkedin_url')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('profiles', function (Blueprint $table) {
            $table->dropColumn([
                'footer_heading',
                'footer_heading_en',
                'footer_text',
                'footer_text_en',
                'footer_tagline',
                'footer_tagline_en',
                'contact_email',
                'contact_github_url',
                'contact_linkedin_url',
            ]);
        });
    }
};
