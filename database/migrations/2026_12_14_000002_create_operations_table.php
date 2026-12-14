<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Pas de user_id : l'utilisateur est celui de la catégorie (MCD).
        Schema::create('operations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            // Montant en centimes : pas d'erreur d'arrondi.
            $table->unsignedBigInteger('amount_cents');
            $table->date('operation_date')->index();
            $table->string('label', 200)->nullable();
            $table->timestamps();
            // Suppression logique (EF-B02).
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('operations');
    }
};
