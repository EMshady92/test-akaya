<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\AlmacenesModel;

class AlmacenesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $new_almacen = new AlmacenesModel;
        $new_almacen->name = "Norte";
        $new_almacen->save();

        $new_almacen = new AlmacenesModel;
        $new_almacen->name = "Sur";
        $new_almacen->save();

        $new_almacen = new AlmacenesModel;
        $new_almacen->name = "Este";
        $new_almacen->save();

        $new_almacen = new AlmacenesModel;
        $new_almacen->name = "Oeste";
        $new_almacen->save();
    }
}
