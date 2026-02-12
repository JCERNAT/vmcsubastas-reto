<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Ejecuta las migraciones.
     * Crea la tabla films según el esquema del proyecto Node.js (SWAPI).
     */
    public function up(): void
    {
        Schema::create('films', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->unsignedInteger('episode_id');
            $table->text('opening_crawl');
            $table->string('director');
            $table->string('producer');
            $table->date('release_date');
            $table->json('characters')->nullable();
            $table->json('planets')->nullable();
            $table->json('starships')->nullable();
            $table->json('vehicles')->nullable();
            $table->json('species')->nullable();
            $table->string('url');
            $table->timestamps();
        });
    }

    /**
     * Revierte las migraciones.
     */
    public function down(): void
    {
        Schema::dropIfExists('films');
    }
};
