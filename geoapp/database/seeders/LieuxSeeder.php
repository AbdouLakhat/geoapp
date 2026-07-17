<?php

namespace Database\Seeders;

use App\Models\Lieuxmodel;
use Illuminate\Database\Seeder;

class LieuxSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Lieuxmodel::create([
            'nom'       => 'Place de l\'Indépendance',
            'latitude'  => 14.66923,
            'longitude' => -17.43198,
            'type_id'   => 2,
        ]);

        Lieuxmodel::create([
            'nom'       => 'Monument de la Renaissance Africaine',
            'latitude'  => 14.7167,
            'longitude' => -17.4849,
            'type_id'   => 3,
        ]);

        Lieuxmodel::create([
            'nom'       => 'Marché Sandaga',
            'latitude'  => 14.6708,
            'longitude' => -17.4342,
            'type_id'   => 4,
        ]);

        Lieuxmodel::create([
            'nom'       => 'Île de Gorée',
            'latitude'  => 14.6672,
            'longitude' => -17.3985,
            'type_id'   => 5,
        ]);

        Lieuxmodel::create([
            'nom'       => 'Mosquée de la Divinité',
            'latitude'  => 14.716186454337144,
            'longitude' => -17.490307621479374,
            'type_id'   => 6,
        ]);
        Lieuxmodel::create([
            'nom'       => 'Place de l\'Indépendance',
            'latitude'  => 14.66923,
            'longitude' => -17.43198,
            'type_id'   => 8,
        ]);
    }
}
