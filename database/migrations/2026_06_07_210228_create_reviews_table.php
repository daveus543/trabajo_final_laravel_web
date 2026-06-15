<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('perfume_id')->constrained()->onDelete('cascade');
            $table->integer('rating'); // 1 a 5 estrellas
            $table->text('comment'); // Comentario obligatorio
            $table->integer('duration'); // Horas promedio
            $table->integer('projection_value'); // Valor numérico para promedios (1, 2 o 3)
            $table->string('projection'); // Texto descriptivo: leve, moderado o intenso
            
            // Restricción clave: Un usuario solo opina una vez por perfume
            $table->unique(['user_id', 'perfume_id']); 
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};