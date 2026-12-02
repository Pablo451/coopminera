<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('solicitudes', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 150);
            $table->string('carnet', 20)->unique(); // Evita que se dupliquen el mismo carnet
            $table->string('celular', 20);
            $table->integer('edad');
            $table->string('puesto', 100);
            $table->text('experiencia');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('solicitudes');
    }
};
