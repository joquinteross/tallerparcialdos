<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UsuariosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        for ($i=1; $i < 500000; $i++) { 
            # code...
        
        DB::table('usuarios')->insert([
            'nombres' => 'johan',
            'estudios' => 'bachiller'

        ]);
        }
    }
}
