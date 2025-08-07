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
        Schema::create('redemptions', function (Blueprint $table) {
            $table->id();

            // Store, bei dem eingelöst wurde
            $table->foreignId('store_id')->constrained()->onDelete('cascade');

            // Optional: eingelöst von welchem Benutzer
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();

            // Zeitpunkt der Einlösung
            $table->timestamp('redeemed_at');

            $table->timestamps(); // created_at, updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('redemptions');
    }
};
