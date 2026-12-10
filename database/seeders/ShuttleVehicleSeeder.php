<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ShuttleVehicle;

class ShuttleVehicleSeeder extends Seeder
{
    public function run(): void
    {
        ShuttleVehicle::create([
            'code' => 'EV-01',
            'size' => 14,
            'active_status' => 'running',
            'current_lat' => 12.6629916,
            'current_long' => 102.1039476,
        ]);

        ShuttleVehicle::create([
            'code' => 'EV-02',
            'size' => 14,
            'active_status' => 'running',
            'current_lat' => 12.6647382,
            'current_long' => 102.1033589,
        ]);

        ShuttleVehicle::create([
            'code' => 'EV-03',
            'size' => 20,
            'active_status' => 'hold',
            'current_lat' => 12.6635120,
            'current_long' => 102.1041200,
        ]);
    }
}