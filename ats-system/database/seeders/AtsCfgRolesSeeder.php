<?php
namespace Database\Seeders;

use App\Models\AtsCfgRole;
use Illuminate\Database\Seeder;

class AtsCfgRolesSeeder extends Seeder
{
    public function run(): void
    {
        AtsCfgRole::updateOrCreate(
            ['name' => 'Admin'],
            ['permissions' => [
                'manage_users' => true,
                'manage_jobs' => true,
                'schedule_interviews' => true,
            ]]
        );

        AtsCfgRole::updateOrCreate(
            ['name' => 'HR'],
            ['permissions' => [
                'manage_users' => false,
                'manage_jobs' => true,
                'schedule_interviews' => true,
            ]]
        );
    }
}
