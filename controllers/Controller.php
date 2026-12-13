<?php

class Controller {
    private ?string $userName;
    private array $params;

    function __construct(?string $currentUserName, array $params=[]) {
        $this->userName = $currentUserName;
        $this->params = $params;
    }

    public function main() : void {

        $userName = $this->userName;
        $statusMsg = '';
        include ('templates/t_landing.php');
    }

    // NUEVO: página de perfil
    public function perfil() : void {

        $userName = $this->userName;
        $statusMsg = '';
        include ('templates/t_perfil.php');
    }

    // Página de generar pedido
    public function pedido() : void {
        $platos = [];
        $errorInfo = '';
        $userName = $this->userName;
        $statusMsg = '';

        // Bloque 1: modelo
        try {
            include_once "model/Menu.php";
            $m = new Menu();
            $platos = $m->getAll();

            // Si se ha pulsado "Comprobar ofertas", creamos el pedido
            if (isset($_POST['boton']) && $_POST['boton'] == 'comprobar') {
                include_once "model/Pedido.php";

                // Guardamos lo que ha escrito para no perderlo
                $_SESSION['cantidades'] = $_POST['cantidad'] ?? [];

                $pedido = new Pedido($platos, $_SESSION['cantidades']);
                $_SESSION['lineas'] = $pedido->getAll();
                $_SESSION['total'] = $pedido->getTotal();
                $statusMsg = 'Pedido comprobado.';
            }
        } catch (Throwable $e) {
            $errorInfo = $e->getMessage();
            // Si el pedido tiene errores, borramos el resumen anterior
            unset($_SESSION['lineas'], $_SESSION['total']);
        }

        // Recuperamos de la sesión el pedido guardado, si lo hay
        $cantidades = $_SESSION['cantidades'] ?? [];
        $lineas = $_SESSION['lineas'] ?? [];
        $total = $_SESSION['total'] ?? 0;
        $comprobado = !empty($lineas);

        // Bloque 2: vista
        if (!empty($platos)) {
            // Los errores del pedido se muestran en la misma página
            if (!empty($errorInfo)) {
                $statusMsg = $errorInfo;
            }
            include ('templates/t_pedido.php');
        } else {
            if (empty($errorInfo)) {
                $errorInfo = 'Unknown error: no hay platos';
            }
            include ('templates/t_error.php');
        }
    }

        // Página de gestión de carta
    public function carta() : void {
        $platos = [];
        $errorInfo = '';
        $userName = $this->userName;
        $statusMsg = '';

        // Bloque 1: pedir los datos al modelo
        try {
            include_once "model/Menu.php";
            $m = new Menu();
            $platos = $m->getAll();
        } catch (Throwable $e) {
            $errorInfo = $e->getMessage();
        }

        // Bloque 2: decidir qué vista mostrar
        if (!empty($platos)) {
            include ('templates/t_carta.php');
        } else {
            if (empty($errorInfo)) {
                $errorInfo = 'Unknown error: no hay platos';
            }
            include ('templates/t_error.php');
        }
    }

    // NUEVO: página de mejores clientes
    public function clientes() : void {

        $userName = $this->userName;
        $statusMsg = '';
        include ('templates/t_clientes.php');
    }

    public function talleres() : void {
        $garageList = [];
        $errorInfo = '';
        $userName = $this->userName;
        $statusMsg = '';

        try {
            include_once "model/Taller.php";
            $t = new Taller();
            $garageList = $t->getAll();
        } catch (Throwable $e) {
            $errorInfo = $e->getMessage();
        }
        if(!empty($garageList)) {
            $garageList_as_key_value = [];
            foreach($garageList as $g) {
                if((isset($g['id']) && isset($g['nombre']))) {
                    $garageList_as_key_value[$g['id']] = $g['nombre'];
                }
            }
            $garageList = $garageList_as_key_value;

            include ('templates/t_talleres_form.php');
        } else {
            if(empty($errorInfo)) {
                $errorInfo = 'Unknown error';
            } 
            include ('templates/t_error.php');
        }
    }

    public function infoTaller() : void {
        $garageInfo = [];
        $errorInfo = '';
        $userName = $this->userName;
        $statusMsg = '';

        if(empty($_GET['id'])) {
            $errorInfo = 'Garage id not set';
        } else {
            $id = $_GET['id'];
            try {
                include_once "model/Taller.php";
                $t = new Taller();
                $garageInfo = $t->getOne($id);
            } catch (Throwable $e) {
                $errorInfo = $e->getMessage();
            }
        }
        if(!empty($garageInfo)) {
            include ('templates/t_taller_info.php');
        } else {
            if(empty($errorInfo)) {
                $errorInfo = 'Unknown error: no garageInfo data';
            }
            include ('templates/t_error.php');
        }
    }

    public function showActionNotDefinedError() : void {
        $errorInfo = 'Action not defined';
        $userName = $this->userName;
        $statusMsg = '';
        include ('templates/t_error.php');
    }

    public function showMethodError(string $methodName) : void {
        $errorInfo = 'method not found';
        $userName = $this->userName;
        $statusMsg = '';
        include ('templates/t_error.php');
    }

    public function userNotAllowed() : void {
        $errorInfo = 'User not allowed';
        $userName = $this->userName;
        $statusMsg = '';
        include ('templates/t_error.php');
    }

    public function login() : void {
        $userName = null;
        $statusMsg = '';

        if(!isset($this->params['user']) || !isset($this->params['pass'])) {
            $errorInfo = 'No user or pass provided';
            include ('templates/t_error.php');

        } else {
            $user = $this->params['user'];
            $pass = $this->params['pass'];

            include_once "model/Usuario.php";
            $u = new Usuario();
            $status = $u->validateUserPass($user, $pass);

            if($status == true) {
                $_SESSION['user'] = $user;
                $userName = $user;
                $statusMsg = "User \"$userName\" connected";
            } else {
                $statusMsg = 'Can\'t login: User or password invalid';
            }

            include ('templates/t_landing.php');
        }
    }

    public function logout() : void {
        include_once "model/Usuario.php";
        $u = new Usuario();
        session_destroy();
        unset($_SESSION['user']);
        $userName = null;
        $statusMsg = "User \"{$this->userName}\" disconnected";
        
        include ('templates/t_landing.php');
    }
}