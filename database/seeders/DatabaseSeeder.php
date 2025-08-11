<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Database\Seeders\ApplyServiceSeeder;


class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

    //     User::factory()->create([
    //         'name' => 'Test User',
    //         'email' => 'test@example.com',
    //     ]);


    $this->call([
        UserSeeder::class,
        JobSeeder::class,
        ApplyServiceSeeder ::class,
         InvitationSeeder::class,
         JobSkillSeeder::class,
         SoloSeeder::class,
        CompanySeeder::class,
        JobQuestionSeeder::class,
    ]);
}
}
