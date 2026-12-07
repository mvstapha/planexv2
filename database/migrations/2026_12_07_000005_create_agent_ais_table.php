<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('agent_ai', function (Blueprint $table) {
            $table->id();

            $table->foreignId('cabinet_id')
                ->constrained('cabinet')
                ->cascadeOnDelete();

            $table->string('nom', 100);
            $table->string('voix', 100)->nullable();
            $table->string('langue', 50)->nullable();
            $table->string('ton', 100)->nullable();

            $table->enum('statut', ['active', 'inactive'])
                ->default('active');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('agent_ai');
    }
};