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
        Schema::create('ats_candidates', function (Blueprint $table) {
            $table->id();
            $table->string('full_name');
            $table->string('email')->unique();
            $table->string('mobile_no');
            $table->date('DOB');
            $table->text('address');
            $table->string('city');
            $table->string('higher_education');
            $table->text('skills');
            $table->enum('gender',['male','female','others']);
            $table->enum('technical_independent',['yes','no']);
            $table->string('referral_source');
            $table->string('resume');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ats_candidates');
    }
};
