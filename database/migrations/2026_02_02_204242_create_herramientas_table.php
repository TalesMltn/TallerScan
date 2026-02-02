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
        Schema::create('herramientas', function (Blueprint $table) {
            $table->string('nombre');
            $table->string('slug')->unique();
            $table->string('imagen')->nullable();
            $table->integer('stock')->default(0);
            $table->string('marca')->nullable();
            $table->text('descripcion')->nullable();
            $table->boolean('visible')->default(true);
            $table->enum('estado', ['óptimo', 'mantenimiento', 'dañado'])->default('óptimo');
            $table->foreignId('categoria_id')->constrained()->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('herramientas');
    }
};
