<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();

            $table->foreignId('cabinet_id')
                ->constrained('cabinet')
                ->cascadeOnDelete();

            $table->string('nom', 150);
            $table->string('email')->unique();
            $table->string('password');

            $table->foreignId('type_user_id')
                ->constrained('type_user')
                ->restrictOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};