<?php

namespace App\Database\Seeders;

use CodeIgniter\Database\Seeder;

class SoldesSeeder extends Seeder
{
    public function run()
    {
        $annee = date('Y');
        
        // Récupérer tous les employés
        $employes = $this->db->table('employes')->get()->getResult();
        
        // Récupérer tous les types de congés
        $typesConges = $this->db->table('types_conge')->get()->getResult();
        
        foreach ($employes as $employe) {
            foreach ($typesConges as $type) {
                // Admin et RH ont plus de jours
                if ($employe->role == 'admin' && $type->libelle == 'Congés Payés') {
                    $joursAttribues = 30;
                } elseif ($employe->role == 'rh' && $type->libelle == 'Congés Payés') {
                    $joursAttribues = 28;
                } else {
                    $joursAttribues = $type->jours_annuels;
                }
                
                // Ne pas insérer si 0 jours attribués
                if ($joursAttribues > 0) {
                    $data = [
                        'employe_id' => $employe->id,
                        'type_conge_id' => $type->id,
                        'annee' => $annee,
                        'jours_attribues' => $joursAttribues,
                        'jours_pris' => 0,
                    ];
                    
                    $this->db->table('soldes')->insert($data);
                }
            }
        }
    }
}