<?php

namespace App\Database\Seeders;

use CodeIgniter\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->call(DepartementsSeeder::class);
        $this->call(TypesCongeSeeder::class);
        $this->call(EmployesSeeder::class);
        $this->call(SoldesSeeder::class);
        
        echo "✅ Tous les seeders ont été exécutés avec succès !\n";
    }
}