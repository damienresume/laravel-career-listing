<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Career;
use App\Models\Employer;
use App\Models\Tag;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory(5)->create();
        Employer::factory(15)->create();

        // Create the specific tags you want
        $tagNames = ['Engineering', 'Business', 'Data', 'Design', 'Marketing', 'Sales', 'Support', 'Product Management'];
        foreach ($tagNames as $name) {
            Tag::firstOrCreate(['name' => $name]); // This creates them if they don't exist
        }

        // Now create careers. If careers need to be associated with tags,
        // attach them after creation.
        Career::factory(15)->create()->each(function ($career) {
            // Attach a random number of tags (1 to 3) to each career
            // Ensure you have tags in the database before running this!
            $career->tags()->attach(
                Tag::inRandomOrder()->limit(rand(1, 3))->pluck('id')
            );
        });
    }
}
