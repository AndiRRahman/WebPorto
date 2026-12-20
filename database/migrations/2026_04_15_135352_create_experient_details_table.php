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
        Schema::create('experient_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('experient_id');
            $table->json('layout_data')->nullable(); // Stores grid blocks data
            $table->timestamps();

            $table->foreign('experient_id')->references('id')->on('experients')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('experient_details');
    }
};
