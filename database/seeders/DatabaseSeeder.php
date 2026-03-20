<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\sucursal;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();
        
        sucursal::create([
            'nombre' => 'Sucursal Principal',
            'direccion' => 'Calle Principal 123',
        ]);
        user::create([
            'name' => 'Admin',
            'role' => 'admin',
            'email' => 'hola@gmail.com',
            'password' => bcrypt('123456'),
            'sucursal_id' => 1,
        ]);
    }
}
