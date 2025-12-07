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
        Schema::create('ats_cfg_interviews', function (Blueprint $table) {
            $table->id();
             $table->string('round_name');   // e.g., Technical, HR
    $table->string('round_type')->nullable(); // e.g., Online, In-person
    $table->text('instructions')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ats_cfg_interviews');
    }
};
