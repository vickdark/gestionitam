<?php

namespace App\Controllers;

use App\Core\Controller;

class LandingController extends Controller
{
    /**
     * Muestra la página de inicio pública (Landing Page)
     */
    public function index()
    {
        // Si ya está logueado, redirigir al dashboard
        if (isset($_SESSION['user_id'])) {
            $this->redirect(url('dashboard'));
        }

        $this->view('landing', [
            'title' => 'Infraestructura Robusta para PHP'
        ], 'guest');
    }
}
