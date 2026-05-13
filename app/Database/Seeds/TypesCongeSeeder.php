<?php

namespace App\Database\Seeders;

use CodeIgniter\Database\Seeder;

class TypesCongeSeeder extends Seeder
{
    public function run()
    {
        $data = [
            ['libelle' => 'Congés Payés', 'jours_annuels' => 25, 'deductible' => 1],
            ['libelle' => 'RTT', 'jours_annuels' => 12, 'deductible' => 1],
            ['libelle' => 'Congés Sans Solde', 'jours_annuels' => 0, 'deductible' => 0],
            ['libelle' => 'Congés Maladie', 'jours_annuels' => 10, 'deductible' => 1],
        ];

        foreach ($data as $type) {
            $this->db->table('types_conge')->insert($type);
        }
    }
}