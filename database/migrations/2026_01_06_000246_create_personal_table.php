<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('personal', function (Blueprint $table) {
            $table->id();

            $table->string('codigo', 50)->unique();
            $table->string('cedula', 30)->unique();

            $table->string('nombres', 120);
            $table->string('apellidos', 120);

            $table->enum('genero', ['M', 'F', 'Otro'])->nullable();
            $table->string('rh', 5)->nullable();

            $table->date('fecha_nacimiento')->nullable();
            $table->unsignedTinyInteger('edad')->nullable();

            $table->string('numero_personal', 30)->nullable();
            $table->string('numero_emergencia', 30)->nullable();

            $table->string('correo', 190)->nullable()->unique();

            $table->enum('estado', ['ACTIVO', 'INACTIVO', 'LISTA_NEGRA'])->default('ACTIVO');

            $table->timestamps();

            $table->index(['cedula', 'nombres', 'apellidos', 'estado']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('personal');
    }
};
