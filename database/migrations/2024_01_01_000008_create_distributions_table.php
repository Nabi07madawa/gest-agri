<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('distributions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('intrant_id')->constrained('intrants')->cascadeOnDelete();
            $table->foreignId('producteur_id')->constrained('producteurs')->cascadeOnDelete();
            $table->decimal('quantite', 10, 2);
            $table->date('date_distribution');
            $table->string('campagne');
            $table->text('observations')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('distributions');
    }
};
