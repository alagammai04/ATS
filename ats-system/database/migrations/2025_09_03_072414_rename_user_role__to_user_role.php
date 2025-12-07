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
        // Rename table user_role_ → user_role
        Schema::rename('user_role_', 'user_role');
    }

    /**
     * Reverse the migrations.
     */
  public function down(): void
    {
        // Rollback rename user_role → user_role_
        Schema::rename('user_role', 'user_role_');
    }
};
    
