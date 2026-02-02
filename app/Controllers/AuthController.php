<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Usuario;
use App\Core\Mailer;

class AuthController extends Controller
{
    /**
     * Muestra la vista de login
     */
    public function showLogin()
    {
        // Si ya está logueado, redirigir al dashboard
        if (isset($_SESSION['user_id'])) {
            header('Location: ' . url('dashboard'));
            exit;
        }

        $this->view('auth/login', [
            'title' => 'Iniciar Sesión'
        ], 'auth'); 
    }

    /**
     * Procesa el inicio de sesión
     */
    public function login()
    {
        $data = $this->getJsonBody();

        if (empty($data['email']) || empty($data['password'])) {
            $this->json(['success' => false, 'message' => 'Email y contraseña son obligatorios'], 400);
        }

        $usuarioModel = new Usuario();
        $user = $usuarioModel->findByEmail($data['email']);

        if (!$user || !password_verify($data['password'], $user['password'])) {
            $this->json(['success' => false, 'message' => 'Credenciales incorrectas'], 401);
            return;
        }

        // Verificar si el usuario está activo
        if (isset($user['activo']) && $user['activo'] == 0) {
            $this->json([
                'success' => false, 
                'message' => 'Tu cuenta ha sido deshabilitada. Contacta al administrador del sistema.'
            ], 403);
            return;
        }

        // Establecer sesión
        session_regenerate_id(true); // Prevenir Session Fixation
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['nombre'];
        $_SESSION['user_nickname'] = $user['nickname'];
        $_SESSION['user_rol'] = $user['rol_nombre'];
        $_SESSION['last_activity'] = time(); // Para control de duración de sesión
        csrf_token(); // Generar token CSRF para la sesión si no existe

        $this->json([
            'success' => true, 
            'message' => '¡Bienvenido al sistema!',
            'redirect' => url('dashboard')
        ]);
    }

    /**
     * Cierra la sesión
     */
    public function logout()
    {
        session_destroy();
        header('Location: ' . url('login'));
        exit;
    }

    /**
     * Renueva la actividad de la sesión
     */
    public function renew()
    {
        $_SESSION['last_activity'] = time();
        $this->json([
            'success' => true,
            'message' => 'Sesión renovada correctamente',
            'expires_at' => $_SESSION['last_activity'] + (5 * 60 * 60)
        ]);
    }

    /**
     * Procesa la solicitud de recuperación de contraseña
     */
    public function forgotPassword()
    {
        $data = $this->getJsonBody();
        $email = $data['email'] ?? '';

        if (empty($email)) {
            $this->json(['success' => false, 'message' => 'El correo es obligatorio'], 400);
        }

        $usuarioModel = new Usuario();
        $user = $usuarioModel->findByEmail($email);

        if (!$user) {
            // Por seguridad, no decimos si el email existe o no
            $this->json(['success' => true, 'message' => 'Si el correo existe, recibirás un enlace de recuperación']);
        }

        $token = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $expires = date('Y-m-d H:i:s', strtotime('+1 hour'));

        $usuarioModel->saveResetToken($email, $token, $expires);

        // Renderizar la plantilla de correo
        $appName = \App\Config\Config::getAppName();
        $body = $this->render('emails/forgot_password', [
            'appName' => $appName,
            'user' => $user,
            'token' => $token
        ]);

        $subject = "Recuperación de Contraseña - $appName";

        if (Mailer::send($email, $subject, $body)) {
            $this->json([
                'success' => true,
                'message' => 'El código de recuperación ha sido enviado a tu correo.'
            ]);
        } else {
            $this->json([
                'success' => false,
                'message' => 'No se pudo enviar el correo, intenta más tarde.'
            ], 500);
        }
    }

    /**
     * Procesa el cambio de contraseña con token
     */
    public function resetPassword()
    {
        $data = $this->getJsonBody();
        $token = $data['token'] ?? '';
        $newPassword = $data['password'] ?? '';

        if (empty($token) || empty($newPassword)) {
            $this->json(['success' => false, 'message' => 'Token y contraseña son obligatorios'], 400);
        }

        $usuarioModel = new Usuario();
        $user = $usuarioModel->verifyResetToken($token);

        if (!$user) {
            $this->json(['success' => false, 'message' => 'Token inválido o expirado'], 401);
        }

        $hashedPassword = password_hash($newPassword, PASSWORD_BCRYPT);
        $usuarioModel->updatePassword($user['id'], $hashedPassword);

        $this->json([
            'success' => true,
            'message' => 'Contraseña actualizada correctamente. Ya puedes iniciar sesión.'
        ]);
    }
}
