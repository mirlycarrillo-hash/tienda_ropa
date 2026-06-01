<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('prendas', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');                                              // ← AGREGADO
            $table->string('talla');                                               // ← AGREGADO
            $table->decimal('precio', 8, 2);                                      // ← AGREGADO
            $table->integer('stock');                                              // ← AGREGADO
            $table->string('foto')->nullable();                                    // ← AGREGADO
            $table->foreignId('categoria_id')->constrained('categorias')->onDelete('cascade'); // ← AGREGADO
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prendas');
    }
};