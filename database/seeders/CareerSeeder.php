<?php

namespace Database\Seeders;

use App\Models\Career;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CareerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        
        Career::create(['name' => 'Desarrollo de Software']);
        Career::create(['name' => 'Diseño Grafico']);
        Career::create(['name' => 'Administracion Industrial']);
    }
}
