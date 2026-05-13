<?php

namespace App\Database\Seeders;

use CodeIgniter\Database\Seeder;

class DepartementsSeeder extends Seeder
{
    public function run()
    {
        $data = [
            ['nom' => 'Informatique', 'description' => 'Développement et infrastructure'],
            ['nom' => 'Ressources Humaines', 'description' => 'Gestion du personnel'],
            ['nom' => 'Commercial', 'description' => 'Ventes et relations clients'],
            ['nom' => 'Comptabilité', 'description' => 'Gestion financière'],
            ['nom' => 'Direction', 'description' => 'Direction générale'],
        ];

        foreach ($data as $departement) {
            $this->db->table('departements')->insert($departement);
        }
    }
}