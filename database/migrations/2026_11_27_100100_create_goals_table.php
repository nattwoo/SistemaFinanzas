<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('goals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('name', 80);
            $table->decimal('target_amount', 12, 2);
            $table->date('deadline');
            // Ruta en el disco "public" (storage/app/public/goals/...)
            $table->string('image_path')->nullable();
            $table->timestamps();
        });

        Schema::create('goal_contributions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('goal_id')->constrained()->cascadeOnDelete();
            // Positivo = abono, negativo = retiro
            $table->decimal('amount', 12, 2);
            $table->string('note', 255)->nullable();
            $table->dateTime('contributed_at');
            $table->timestamps();

            $table->index(['goal_id', 'contributed_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('goal_contributions');
        Schema::dropIfExists('goals');
    }
};
