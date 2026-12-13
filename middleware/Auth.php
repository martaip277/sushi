<?php
include_once "model/Usuario.php";

// Middleware (el portero): decide si el usuario puede entrar en cada página
class Auth {

    // Devuelve el usuario conectado, o null si no hay nadie
    public function getCurrentUserName() : ?string {
        return $_SESSION['user'] ?? null;
    }

    // Devuelve true si el usuario puede entrar en esa página (acción)
    public function validateUserAllowed(?string $user, string $action) : bool {
        $ret = false;

        // Páginas que puede ver cualquiera, aunque no esté conectado
        if ($action == 'main' || $action == 'perfil' || $action == 'login' || $action == 'logout'
            || $action == 'showActionNotDefinedError' || $action == 'showMethodError') {
            $ret = true;

        // El resto, solo si está conectado
        } else if (isset($user)) {
            try {
                $u = new Usuario();
                $userInfo = $u->getUserInfo($user);

                if (isset($userInfo['rol']) && $userInfo['rol'] == 'administrador') {
                    // El administrador puede entrar en todo
                    $ret = true;
                } else if ($action != 'carta') {
                    // El cliente puede entrar en todo menos en la gestión de carta
                    $ret = true;
                }
            } catch (Throwable $e) {
                // Si no se pueden leer los usuarios, no dejamos pasar
                $ret = false;
            }
        }
        return $ret;
    }
}
?>