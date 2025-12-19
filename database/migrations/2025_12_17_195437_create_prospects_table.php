<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('prospects', function (Blueprint $table) {
            $table->id();

            $table->enum('demande', [
                'Visiteur',
                'Demande en ligne',
                'Prospect Whatsapp',
                'Google Sheet'
            ]);

            $table->string('nom');
            $table->string('prenom');

            $table->enum('sexe', ['Masculin', 'Feminin']);

            $table->date('date_naissance');
            $table->string('cin');

            $table->enum('canal', [
                'Flayer',
                'Reseaux sociaux',
                'Centre appel',
                'BAO',
                'Bouche a oreille'
            ]);

            $table->string('responsable');
            $table->string('info1');
            $table->string('info2');
            $table->text('note');
            $table->string('email');
            $table->string('tel');
            $table->string('whatsapp');
            $table->string('ville');
            $table->string('adresse');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prospects');
    }
};
