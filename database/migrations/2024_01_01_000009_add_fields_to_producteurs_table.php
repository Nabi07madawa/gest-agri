<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('producteurs', function (Blueprint $table) {
            $table->string('numero_cni')->nullable()->after('email');
            $table->string('genre')->nullable()->after('numero_cni');
            $table->date('date_naissance')->nullable()->after('genre');
            $table->string('statut')->default('Actif')->after('date_naissance');
            $table->string('photo')->nullable()->after('statut');
            $table->string('latitude')->nullable()->after('adresse');
            $table->string('longitude')->nullable()->after('latitude');
        });
    }

    public function down(): void
    {
        Schema::table('producteurs', function (Blueprint $table) {
            $table->dropColumn(['numero_cni', 'genre', 'date_naissance', 'statut', 'photo', 'latitude', 'longitude']);
        });
    }
};
