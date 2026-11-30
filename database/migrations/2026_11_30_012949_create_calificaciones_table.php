<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('calificaciones', function (Blueprint $table): void {
            $table->bigInteger('id')->primary();
            $table->text('estudiante');
            $table->text('docente');
            $table->string('asignatura', 60);
            $table->string('carrera', 60);
            $table->string('universidad', 100);
            $table->string('periodo', 20);
            $table->string('actividad_evaluada', 100);
            $table->decimal('nota', 3, 2);
            $table->timestamp('fecha');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('calificaciones');
    }
};
