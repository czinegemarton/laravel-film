<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Az egyszerű "törzsadat" táblák (nyelv, ország, kategória, stúdió, személyek, rendezők).
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('languages', function (Blueprint $table) {
            $table->id('lang_id');
            $table->string('language');
        });

        Schema::create('countries', function (Blueprint $table) {
            $table->id('country_id');
            $table->string('country');
        });

        Schema::create('genres', function (Blueprint $table) {
            $table->id('genre_id');
            $table->string('name');
        });

        Schema::create('studios', function (Blueprint $table) {
            $table->id('studio_id');
            $table->string('studio');
        });

        Schema::create('people', function (Blueprint $table) {
            $table->id('person_id');
            $table->string('name');
        });

        Schema::create('directors', function (Blueprint $table) {
            $table->id('director_id');
            $table->string('name');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('directors');
        Schema::dropIfExists('people');
        Schema::dropIfExists('studios');
        Schema::dropIfExists('genres');
        Schema::dropIfExists('countries');
        Schema::dropIfExists('languages');
    }
};
