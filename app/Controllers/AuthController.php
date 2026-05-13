<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\ProfilPhysiqueModel;

class AuthController extends BaseController
{
    // ==================== AFFICHAGE DES VUES ====================

    public function login()
    {
        if (session()->has('user_id')) {
            // Redirection selon le rôle
            if (session()->get('role') === 'admin') {
                return redirect()->to('/admin');
            }
            return redirect()->to('/dashboard');
        }
        return view('auth/login');
    }

    public function home()
    {
        return view('conges-rh');
    }
  

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login')->with('success', 'Vous êtes déconnecté');
    }
}
