<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Bus;
use App\Models\Route;

class BusSystemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Sample Buses
        Bus::create(['bus_number' => 'RTMI-405', 'plate_number' => 'KAG-1234']);
        Bus::create(['bus_number' => 'RTMI-882', 'plate_number' => 'KAG-5678']);
        Bus::create(['bus_number' => 'LINER-01', 'plate_number' => 'XYZ-9012']);
        Bus::create(['bus_number' => 'LINER-05', 'plate_number' => 'ABC-3456']);

        // Sample Routes in CDO
        Route::create(['route_name' => 'Bugo - Bulua (via Agora)', 'fare' => 25.00]);
        Route::create(['route_name' => 'Lumbia - Cogon Market', 'fare' => 30.00]);
        Route::create(['route_name' => 'Puerto - Gusa - Agora', 'fare' => 20.00]);
        Route::create(['route_name' => 'Upper Balulang - Carmen', 'fare' => 15.00]);
        Route::create(['route_name' => 'Patag - Bulua - Cogon', 'fare' => 18.00]);
    }
}
