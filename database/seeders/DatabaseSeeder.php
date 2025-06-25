<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Career;
use App\Models\Employer;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory(10)->create();
        Career::factory(200)->create();
        Employer::factory(100)->create();
    }
}
