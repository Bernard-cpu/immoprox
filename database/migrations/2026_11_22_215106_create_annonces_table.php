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
        Schema::create('annonces', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bailleur_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('admin_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('quartier_id')->constrained('quartiers');

            $table->string('titre');
            $table->text('description');
            $table->enum('type_bien', ['chambre', 'appartement', 'boutique']);
            $table->unsignedInteger('loyer');
            $table->unsignedInteger('caution');
            $table->unsignedTinyInteger('nb_pieces');
            $table->string('adresse');
            $table->decimal('latitude', 10, 7);
            $table->decimal('longitude', 10, 7);
            $table->enum('statut', ['en_attente', 'publiee', 'refusee', 'louee'])->default('en_attente');

            $table->timestamps();
            $table->softDeletes();

            $table->index(['statut', 'quartier_id', 'loyer']);
            $table->index('type_bien');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('annonces');
    }
};


