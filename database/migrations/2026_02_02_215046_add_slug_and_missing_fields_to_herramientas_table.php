<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('herramientas', function (Blueprint $table) {
            // Agrega solo si no existe (para evitar errores si ya tienes algunos)
            if (!Schema::hasColumn('herramientas', 'slug')) {
                $table->string('slug')->unique()->nullable()->after('nombre');
            }

            if (!Schema::hasColumn('herramientas', 'imagen')) {
                $table->string('imagen')->nullable()->after('categoria_id');
            }

            if (!Schema::hasColumn('herramientas', 'visible')) {
                $table->boolean('visible')->default(true)->after('descripcion');
            }

            if (!Schema::hasColumn('herramientas', 'estado')) {
                $table->enum('estado', ['óptimo', 'mantenimiento', 'dañado'])->default('óptimo')->after('visible');
            }

            // Si quieres precio o cualquier otro, agrégalo aquí
            // $table->decimal('precio', 8, 2)->nullable()->after('marca');
        });
    }

    public function down(): void
    {
        Schema::table('herramientas', function (Blueprint $table) {
            $table->dropColumn(['slug', 'imagen', 'visible', 'estado']);
        });
    }
};