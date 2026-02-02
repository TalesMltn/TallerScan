<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('categorias', function (Blueprint $table) {
            // Agrega solo las columnas que faltan (si ya existen, no las crea de nuevo)
            if (!Schema::hasColumn('categorias', 'slug')) {
                $table->string('slug')->unique()->nullable()->after('nombre');
            }

            if (!Schema::hasColumn('categorias', 'imagen')) {
                $table->string('imagen')->nullable()->after('slug');
            }

            if (!Schema::hasColumn('categorias', 'stock')) {
                $table->integer('stock')->default(0)->after('imagen');
            }

            if (!Schema::hasColumn('categorias', 'descripcion')) {
                $table->text('descripcion')->nullable()->after('stock');
            }

            if (!Schema::hasColumn('categorias', 'visible')) {
                $table->boolean('visible')->default(true)->after('descripcion');
            }

            if (!Schema::hasColumn('categorias', 'estado')) {
                $table->enum('estado', ['óptimo', 'mantenimiento', 'dañado'])->default('óptimo')->after('visible');
            }
        });
    }

    public function down(): void
    {
        Schema::table('categorias', function (Blueprint $table) {
            $table->dropColumn(['slug', 'imagen', 'stock', 'descripcion', 'visible', 'estado']);
        });
    }
};