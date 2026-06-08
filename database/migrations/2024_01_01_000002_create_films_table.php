<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('films', function (Blueprint $table) {
            $table->id('film_id');
            $table->string('title');
            $table->integer('release_year')->nullable();
            $table->integer('duration_minutes')->nullable();
            $table->text('description')->nullable();
            $table->foreignId('language_id')->nullable()->constrained('languages', 'lang_id')->nullOnDelete();
            $table->foreignId('country_id')->nullable()->constrained('countries', 'country_id')->nullOnDelete();
            $table->foreignId('genre_id')->nullable()->constrained('genres', 'genre_id')->nullOnDelete();
            $table->foreignId('studio_id')->nullable()->constrained('studios', 'studio_id')->nullOnDelete();
            $table->float('rating_avg')->nullable();
            $table->boolean('subtitles')->default(false);
            $table->binary('film_cover')->nullable(); // a borító BLOB-ként, mint az eredetiben
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('films');
    }
};
