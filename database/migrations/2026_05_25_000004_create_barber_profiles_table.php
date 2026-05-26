<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('barber_profiles', function (Blueprint $table) {
            $table->id();
            $table->string('name')->default('Barbeiro');
            $table->string('photo_url')->nullable();
            $table->text('bio')->nullable();
            $table->text('address')->nullable();
            $table->string('instagram')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('barber_profiles');
    }
};
