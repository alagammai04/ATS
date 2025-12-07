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
        Schema::create('ats_interviews', function (Blueprint $table) {
            $table->id();
             $table->unsignedBigInteger('candidate_id');
    $table->unsignedBigInteger('config_id'); // which round
    $table->dateTime('interview_date');
    $table->string('status')->default('Scheduled'); // Scheduled, Completed
    $table->text('feedback')->nullable();
    $table->string('result')->nullable(); 
            $table->timestamps();
              $table->foreign('candidate_id')->references('id')->on('ats_candidates')->onDelete('cascade');
    $table->foreign('config_id')->references('id')->on('ats_cfg_interviews')->onDelete('cascade');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ats_interviews');
    }
};
