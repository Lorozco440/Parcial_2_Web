<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('estudiantes', function (Blueprint $table) {
        $table->id();
        $table->string('carne_1');
        $table->string('carne_2');
        $table->string('carne_3');
        $table->string('nombre_completo');
        $table->string('apellidos');
        $table->string('dpi');
        $table->string('nit')->nullable();
        $table->string('email');
        $table->string('otro_email')->nullable();
        $table->string('telefono_movil');
        $table->string('otro_telefono_movil')->nullable();
        $table->string('archivo_dpi')->nullable(); // ruta del archivo
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('estudiantes');
    }
};
