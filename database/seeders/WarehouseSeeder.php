<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Warehouse;

class WarehouseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Warehouse::create(['name' => 'Gudang A', 'location' => 'Jakarta']);
        Warehouse::create(['name' => 'Gudang B', 'location' => 'Bandung']);
        $this->call(WarehouseSeeder::class);

    }

}
