<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('operations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete(); // cliente dueño
            $table->string('servicio', 50);                  // slug de config/incuseg.php
            $table->string('referencia', 100);               // contenedor, booking, placa...
            $table->string('origen', 150)->nullable();
            $table->string('destino', 150)->nullable();
            $table->dateTime('programada_at')->nullable();
            $table->string('estado', 20)->default('programada');
            $table->text('observaciones')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'estado']);
        });

        Schema::create('operation_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('operation_id')->constrained()->cascadeOnDelete();
            $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('nombre');        // nombre original del archivo
            $table->string('path');          // ruta en storage/app/private
            $table->string('mime', 100)->nullable();
            $table->unsignedBigInteger('size')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('operation_documents');
        Schema::dropIfExists('operations');
    }
};
