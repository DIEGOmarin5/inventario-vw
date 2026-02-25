<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('activos', function (Blueprint $table) {
            $table->id();

            // Esenciales
            $table->string('numero_producto', 30)->unique(); // folio
            $table->string('numero_serie', 80)->unique();    // service tag
            $table->string('ip_actual', 45)->nullable();     // IPv4/IPv6
            $table->text('caracteristicas')->nullable();

            // Relación a categoría
            $table->foreignId('categoria_id')->constrained('categorias');

            // Asignación simple (para no atrasarte)
            $table->enum('tipo_asignacion', ['PERSONA', 'DEPARTAMENTO'])->nullable();
            $table->string('asignado_a', 150)->nullable();

            // Estado básico
            $table->enum('estado', ['LIBRE','ASIGNADO','REPARACION','BAJA'])->default('LIBRE');

            $table->timestamps();

            $table->index('estado');
            $table->index('asignado_a');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activos');
    }
};
