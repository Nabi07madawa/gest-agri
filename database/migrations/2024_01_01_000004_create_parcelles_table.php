<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('parcelles', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->decimal('superficie', 10, 2);
            $table->string('localisation')->nullable();
            $table->string('culture')->nullable();
            $table->foreignId('producteur_id')->constrained('producteurs')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('parcelles');
    }
};
