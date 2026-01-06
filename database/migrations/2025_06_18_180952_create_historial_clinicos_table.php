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
        Schema::create('historial_clinicos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('paciente_id')->constrained('pacientes')->onDelete('cascade');
            $table->foreignId('cita_id')->constrained('citas')->onDelete('cascade');
            $table->date('fecha_registro');
            $table->text('descripcion')->nullable(); // resumen general
            $table->text('diagnostico')->nullable();
            $table->text('tratamiento')->nullable();
            $table->string('forma_llegada')->nullable();
            $table->text('temas_abordados')->nullable();
            $table->text('intervencion_terapeutica')->nullable();
            $table->text('tarea_asignada')->nullable();
            $table->text('observaciones_finales')->nullable();
            $table->enum('estado_sesion', ['En Proceso', 'Finalizada', 'Pendiente'])->default('En Proceso');
            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('historial_clinicos');
    }
};
