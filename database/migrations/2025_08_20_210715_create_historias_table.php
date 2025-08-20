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
        Schema::create('historias', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cliente_id')
                ->constrained('clientes')
                ->onDelete('cascade');
            $table->datetime('fecha_consulta');
            $table->string('motivo_consulta');
            $table->text('sintomas')->nullable();
            $table->text('diagnostico');
            $table->text('tratamiento');
            $table->text('observaciones')->nullable();
            $table->string('medico_tratante');
            $table->enum('tipo_consulta', ['consulta', 'control', 'emergencia', 'cirugia'])
                ->default('consulta');
            $table->enum('estado', ['activa', 'archivada', 'eliminada'])
                ->default('activa');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('historias');
    }
};
