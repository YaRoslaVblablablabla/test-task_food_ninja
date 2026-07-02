<?php

namespace Database\Seeders;

use App\Models\Link;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class LinkSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Link::create([
            'user_id' => 3,
            'url' => 'https://www.youtube.com',
            'code' => 's1df4'
        ]);

        Link::create([
            'user_id' => 3,
            'url' => 'https://stackoverflow.com/questions',
            'code' => 's5hv4'
        ]);

        Link::create([
            'user_id' => 3,
            'url' => 'https://about.gitlab.com/',
            'code' => 'n1dm4'
        ]);
    }
}
