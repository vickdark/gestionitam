<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Usuario;

class ProfileController extends Controller
{
    /**
     * Obtiene los datos del perfil del usuario logueado
     */
    public function getProfile()
    {
        $usuarioModel = new Usuario();
        $user = $usuarioModel->getProfileData($_SESSION['user_id']);

        if (!$user) {
            $this->json(['success' => false, 'message' => 'Usuario no encontrado'], 404);
        }

        $this->json([
            'success' => true,
            'data' => $user
        ]);
    }

    /**
     * Cambia la contraseña del usuario logueado
     */
    public function changePassword()
    {
        $data = $this->getJsonBody();

        if (empty($data['current_password']) || empty($data['new_password'])) {
            $this->json(['success' => false, 'message' => 'Todos los campos son obligatorios'], 400);
        }

        $usuarioModel = new Usuario();
        $currentHashedPassword = $usuarioModel->getPassword($_SESSION['user_id']);

        if (!$currentHashedPassword || !password_verify($data['current_password'], $currentHashedPassword)) {
            $this->json(['success' => false, 'message' => 'La contraseña actual es incorrecta'], 401);
        }

        $hashedPassword = password_hash($data['new_password'], PASSWORD_BCRYPT);
        $success = $usuarioModel->updatePassword($_SESSION['user_id'], $hashedPassword);

        if ($success) {
            $this->json([
                'success' => true,
                'message' => 'Contraseña actualizada correctamente'
            ]);
        } else {
            $this->json([
                'success' => false,
                'message' => 'No se pudo actualizar la contraseña en la base de datos'
            ], 500);
        }
    }
}
