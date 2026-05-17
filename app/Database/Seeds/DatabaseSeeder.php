<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->call(InitialSeeder::class);
        $this->call(ProgramPillarsSeeder::class);
        $this->call(TestimonialCarouselSeeder::class);
    }
}
