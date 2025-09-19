<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\ProductosModel;

class ProductosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $new_producto = new ProductosModel;
        $new_producto->nombre = "Playera Nike";
        $new_producto->descripcion = "Playera negra Nike";
        $new_producto->cantidad = 10;
        $new_producto->precio = 120.5;
        $new_producto->save();

        $new_producto = new ProductosModel;
        $new_producto->nombre = "Pans Nike";
        $new_producto->descripcion = "Pans Gris Nike";
        $new_producto->cantidad = 15;
        $new_producto->precio = 350.5;
        $new_producto->save();

        $new_producto = new ProductosModel;
        $new_producto->nombre = "Tenis Nike";
        $new_producto->descripcion = "Tenis Blancos Nike";
        $new_producto->cantidad = 20;
        $new_producto->precio = 3500.5;
        $new_producto->save();

        $new_producto = new ProductosModel;
        $new_producto->nombre = "Playera Rebook";
        $new_producto->descripcion = "Playera negra Rebook";
        $new_producto->cantidad = 11;
        $new_producto->precio = 100.5;
        $new_producto->save();
    }
}
