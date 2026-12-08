<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('creneau_id')->constrained('creneaux')->cascadeOnDelete();
            $table->timestamps();

            $table->unique('creneau_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};