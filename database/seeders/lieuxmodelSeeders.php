<?php

namespace Database\Seeders;

use App\Models\Lieuxmodel;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class lieuxmodelSeeders extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        Lieuxmodel::factory(10)->create();
    }
}
