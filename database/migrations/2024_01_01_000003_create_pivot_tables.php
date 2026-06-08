<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Film–személy és film–rendező kapcsolótáblák.
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('film_people', function (Blueprint $table) {
            $table->foreignId('film_id')->constrained('films', 'film_id')->cascadeOnDelete();
            $table->foreignId('person_id')->constrained('people', 'person_id')->cascadeOnDelete();
            $table->integer('role_id')->default(2); // 2 = színész
            $table->string('character_name')->nullable();
        });

        Schema::create('film_directors', function (Blueprint $table) {
            $table->foreignId('film_id')->constrained('films', 'film_id')->cascadeOnDelete();
            $table->foreignId('director_id')->constrained('directors', 'director_id')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('film_directors');
        Schema::dropIfExists('film_people');
    }
};
