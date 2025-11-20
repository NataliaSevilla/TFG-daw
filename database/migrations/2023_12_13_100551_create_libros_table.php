<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('libros', function (Blueprint $table) {
            // campo creado por defecto.
            $table->id();
            // campos creados
            $table->unsignedBigInteger('id_usuario');
            // Se utiliza este tipo de dato por una isbn son 13 dígitos.
            $table->bigInteger('isbn')->unique();
            $table->string('Nombre');
            $table->string('Editorial');
            $table->string('Autor');
            $table->string('Dueño');
            $table->integer('pag_total');
            $table->integer('pag_actual')->default(0);
            $table->longText('Comentario')->nullable();
            $table->string('Tipo');
            //binary en larave es en sql blob para imágenes y maximo 2mb
            // se uso php artisan migrate:fresh - para eliminar y volver a crear las tablas con este cambio.
            // que el campo binary como máximo sea de 2mb
        //    $table->binary('Portada')->length(2097152)->nullable();
        $table->string('rutaImagen', 255 );
            //Crear la clave foránea
            $table->foreign('id_usuario')->references('id')->on('usuarios');
            // campo creado por defecto.
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('libros');
    }
};
