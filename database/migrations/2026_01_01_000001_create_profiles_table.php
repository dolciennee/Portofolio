<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('profiles', function (Blueprint $table) {
            $table->id();
            $table->string('brand_name')->default('NONA.');
            $table->string('edition_label')->default('BEYOND THE CODE - EDITION 02');
            $table->string('headline')->nullable();
            $table->string('subheadline')->nullable();
            $table->string('roles_bar')->nullable();
            $table->text('hero_bio')->nullable();
            $table->string('availability_text')->default('Open for projects & internships');
            $table->string('location')->default('Jakarta, Indonesia');
            $table->string('avatar_path')->nullable();
            $table->string('cv_path')->nullable();

            // About Me (02)
            $table->string('about_quote')->nullable();
            $table->text('about_story')->nullable();
            $table->json('personal_values')->nullable();
            $table->json('personal_facts')->nullable();
            $table->json('personal_side_items')->nullable();
            $table->json('professional_side_items')->nullable();

            // Closing / Contact (07)
            $table->string('closing_headline')->nullable();
            $table->text('closing_copy')->nullable();
            $table->string('email')->default('hello@nona.dev');
            $table->string('github_url')->nullable();
            $table->string('linkedin_url')->nullable();
            $table->string('instagram_url')->nullable();
            $table->string('dribbble_url')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('profiles');
    }
};
