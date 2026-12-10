<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('profiles', function (Blueprint $table) {
            if (! Schema::hasColumn('profiles', 'discord_url')) {
                $table->string('discord_url')->nullable()->after('instagram_url');
            }
            if (! Schema::hasColumn('profiles', 'character_traits')) {
                $table->json('character_traits')->nullable()->after('about_story');
            }
        });
    }

    public function down(): void
    {
        Schema::table('profiles', function (Blueprint $table) {
            $columns = [];
            if (Schema::hasColumn('profiles', 'discord_url')) {
                $columns[] = 'discord_url';
            }
            if (Schema::hasColumn('profiles', 'character_traits')) {
                $columns[] = 'character_traits';
            }
            if (! empty($columns)) {
                $table->dropColumn($columns);
            }
        });
    }
};
