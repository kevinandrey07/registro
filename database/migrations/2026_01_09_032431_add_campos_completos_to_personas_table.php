<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('personal', function (Blueprint $table) {

            $table->string('ciudad', 80)->nullable()->after('correo');
            $table->string('direccion', 190)->nullable();
            $table->string('barrio', 120)->nullable();

            $table->unsignedTinyInteger('numero_hijos')->nullable();

            $table->enum('orientacion_sexual', [
                'BISEXUAL',
                'HETEROSEXUAL',
                'HOMOSEXUAL',
                'LESBIANA'
            ])->nullable();

            $table->string('eps', 100)->nullable();
            $table->string('arl', 100)->nullable();
            $table->string('pension', 100)->nullable();

            $table->string('camisa', 10)->nullable();
            $table->string('pantalon', 10)->nullable();
            $table->string('botas', 10)->nullable();

            $table->string('departamento', 120)->nullable();
            $table->string('area', 120)->nullable();
            $table->string('subarea', 120)->nullable();
            $table->string('cargo', 120)->nullable();

            $table->string('banco', 120)->nullable();
            $table->string('numero_cuenta', 50)->nullable();
            $table->decimal('salario', 12, 2)->nullable();

            $table->string('tipo_contrato', 80)->nullable();
            $table->date('fecha_contrato_inicial')->nullable();
            $table->unsignedSmallInteger('duracion_contrato_meses')->nullable();

            $table->date('fecha_renovacion')->nullable();
            $table->date('fecha_no_renovacion')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('personal', function (Blueprint $table) {
            $table->dropColumn([
                'ciudad',
                'direccion',
                'barrio',
                'numero_hijos',
                'orientacion_sexual',
                'eps',
                'arl',
                'pension',
                'camisa',
                'pantalon',
                'botas',
                'departamento',
                'area',
                'subarea',
                'cargo',
                'banco',
                'numero_cuenta',
                'salario',
                'tipo_contrato',
                'fecha_contrato_inicial',
                'duracion_contrato_meses',
                'fecha_renovacion',
                'fecha_no_renovacion',
            ]);
        });
    }
};
