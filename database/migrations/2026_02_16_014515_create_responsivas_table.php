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
        Schema::create('responsivas', function (Blueprint $table) {
            $table->id(); 

            $table->foreignId('activo_id')->constrained('activos')->cascadeOnDelete(); 

            // editable
            $table->string('recibo_descripcion', 255); 

            // datos firma (para Sprint siguiente)
            $table->enum('estatus', ['PENDIENTE','FIRMADA','CANCELADA'])->default('PENDIENTE');
            $table->longText('firma_base64')->nullable(); 

            // pdf generado
            $table->string('pdf_path', 255)->nullable(); 


            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('responsivas');
    }
};
