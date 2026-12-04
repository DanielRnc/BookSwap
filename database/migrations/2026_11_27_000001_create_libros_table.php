<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('libros', function (Blueprint $table) {
            $table->id();
            // Usuario que ofrece el libro
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('titulo', 200);
            $table->string('autor', 150);
            $table->string('isbn', 17)->nullable()->unique();
            $table->string('genero', 50);
            $table->unsignedSmallInteger('anio')->nullable();
            $table->enum('estado', ['disponible', 'prestado'])->default('disponible');
            $table->text('sinopsis')->nullable();
            $table->timestamps();

            // Índices para que la búsqueda sobre +1000 registros vaya por debajo de 1 segundo
            $table->index('titulo');
            $table->index('autor');
            $table->index('genero');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('libros');
    }
};
