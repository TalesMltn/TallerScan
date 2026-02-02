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
        Schema::table('categorias', function (Blueprint $table) {
            $table->string('slug')->unique()->after('nombre');
            $table->string('imagen')->nullable()->after('slug');  // Ruta de la imagen, ej: "categorias/taladro.jpg"
            $table->integer('stock')->default(0)->after('imagen');
            $table->text('descripcion')->nullable()->after('stock');
            $table->boolean('visible')->default(true)->after('descripcion');
            $table->enum('estado', ['óptimo', 'mantenimiento', 'dañado'])->default('óptimo')->after('visible');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('categorias');
    }
};
