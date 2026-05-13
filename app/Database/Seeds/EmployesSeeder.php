<?php

namespace App\Database\Seeders;

use CodeIgniter\Database\Seeder;

class EmployesSeeder extends Seeder
{
    public function run()
    {
        // Récupérer les IDs des départements
        $deptInfo = $this->db->table('departements')->where('nom', 'Informatique')->get()->getRow();
        $deptRH = $this->db->table('departements')->where('nom', 'Ressources Humaines')->get()->getRow();
        $deptDirection = $this->db->table('departements')->where('nom', 'Direction')->get()->getRow();

        $data = [
            [
                'nom' => 'Admin',
                'prenom' => 'Super',
                'email' => 'admin@techmada.com',
                'mot_de_passe' => password_hash('admin123', PASSWORD_DEFAULT),
                'role' => 'admin',
                'departement_id' => $deptDirection->id,
                'date_embauche' => '2020-01-01',
                'actif' => 1,
            ],
            [
                'nom' => 'RH',
                'prenom' => 'Responsable',
                'email' => 'rh@techmada.com',
                'mot_de_passe' => password_hash('rh123', PASSWORD_DEFAULT),
                'role' => 'rh',
                'departement_id' => $deptRH->id,
                'date_embauche' => '2021-03-15',
                'actif' => 1,
            ],
            [
                'nom' => 'Dupont',
                'prenom' => 'Jean',
                'email' => 'jean.dupont@techmada.com',
                'mot_de_passe' => password_hash('employe123', PASSWORD_DEFAULT),
                'role' => 'employe',
                'departement_id' => $deptInfo->id,
                'date_embauche' => '2022-06-01',
                'actif' => 1,
            ],
            [
                'nom' => 'Martin',
                'prenom' => 'Sophie',
                'email' => 'sophie.martin@techmada.com',
                'mot_de_passe' => password_hash('employe123', PASSWORD_DEFAULT),
                'role' => 'employe',
                'departement_id' => $deptInfo->id,
                'date_embauche' => '2023-01-10',
                'actif' => 1,
            ],
        ];

        foreach ($data as $employe) {
            $this->db->table('employes')->insert($employe);
        }
    }
}