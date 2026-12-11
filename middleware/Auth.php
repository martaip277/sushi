<?php
include_once "model/Usuario.php";

class Auth {
    
    public function getCurrentUserName() : ?string {
        return $_SESSION['user'] ?? null;
    }
    public function validateUserAllowed(?string $user, string $action) : bool { //para action
        
        $ret = false;

        if(($action == 'main') ||($action == 'showActionNotDefinedError') ||
            ($action == 'showMethodError') || ($action == 'login') || ($action == 'logout')) {
            $ret = true;
        }
        else if(isset($user)) {
            $u = new Usuario();
            $userInfo = $u->getUserInfo($user);
        
            /*
            la lista de permisos por role va en un array bidimensional asociativo, donde
            la clave primaria es el rol y
            la clave secundaria es las páginas de cada rol
            
            ejemplo: 
            $permissions = [
                    ['presi' => ['login', 'logout', 'main', 'talleres', 'infoTaller', ]],
                    ['thief' => ['login', 'logout', 'main', 'talleres']]
            ];
            
            ¡¡cuidado con las páginas de error y el middleware!!
            lo importante es el orden de llamada
            
            */
            if((isset($userInfo['role'])) && ($userInfo['role'] == 'administrador')) {
                // El administrador puede entrar en todo
                $ret = true;
            } else if($action != 'carta') {
                // El cliente puede entrar en todo menos en la gestión de carta
                $ret = true;
            }
        }
        return $ret;
    }

    public function checkPermissions(array $params) : bool { //para login
        $user = $params['user'] ?? '';
        $pass = $params['pass'] ?? '';

        $u = new Usuario();
        return $u->validateUserPass($user, $pass);
    }
}
?>