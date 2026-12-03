<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('canciones', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('nombre', 150);
            $table->string('ritmo', 50);
            $table->unsignedInteger('duracion_segundos');
            $table->string('album', 150);
            $table->unsignedSmallInteger('posicion_en_album');
            $table->string('banda', 150);
            $table->string('interprete', 150);
            $table->string('autor', 150);
            $table->date('fecha_lanzamiento');
            $table->timestamps();

            $table->unique(['album', 'posicion_en_album']); // regla: una posición por álbum
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('canciones');
    }
};
