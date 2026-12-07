<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rdv', function (Blueprint $table) {
            $table->id();

            $table->foreignId('cabinet_id')
                ->constrained('cabinet')
                ->cascadeOnDelete();

            $table->foreignId('client_id')
                ->constrained('clients')
                ->cascadeOnDelete();

            $table->foreignId('agent_ai_id')
                ->nullable()
                ->constrained('agent_ai')
                ->nullOnDelete();

            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->date('date');
            $table->time('heure_debut');
            $table->time('heure_fin');

            $table->enum('statut', [
                'en_attente',
                'confirme',
                'annule',
                'termine'
            ])->default('en_attente');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rdv');
    }
};