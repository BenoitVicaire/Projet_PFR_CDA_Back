<?php

use App\Enums\CategoryType;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('name', 30);
            $table->string('icon', 50);
            $table->string('color', 20);
            $table->enum('type', array_column(CategoryType::cases(), 'value'));
            // Renseigné uniquement pour les catégories par défaut.
            $table->string('system_code', 20)->nullable();
            $table->timestamps();

            // RG-M02 : nom unique par utilisateur.
            $table->unique(['user_id', 'name']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
