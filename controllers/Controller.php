<?php

class Controller { //recibe lo que pide el cliente
    private ?string $userName; //privadas porque solo las usa el controlador
    private array $params; //datos q llegan del $GET

    function __construct(?string $currentUserName, array $params=[]) {
        $this->userName = $currentUserName;
        $this->params = $params;
    }

    // Página de inicio
    public function main() : void {
        $userName = $this->userName;
        $statusMsg = '';
        include ('templates/t_landing.php');
    }

    // Página de perfil: ver, editar o crear un usuario
    public function perfil() : void {
        $userName = $this->userName;
        $statusMsg = '';
        $errorInfo = '';
        $datos = [];
        $paises = [];
        $avatares = [];

        // Bloque 1: modelo
        try {
            include_once "model/Usuario.php";
            $u = new Usuario();
            $paises = $u->getPaises();
            $avatares = $u->getAvatares();

            // Si está conectado, rellenamos el formulario con sus datos guardados
            if (isset($userName)) {
                $datos = $u->getUserInfo($userName);
            }

            if (isset($_POST['guardar'])) {
                // Si no está conectado, es un usuario nuevo
                $nuevo = !isset($userName);

                $datos = [
                    // El username no se puede cambiar: si está conectado, se coge de la sesión
                    'username' => $nuevo ? ($_POST['username'] ?? '') : $userName,
                    'password' => $_POST['password'] ?? '',
                    'nombre'   => $_POST['nombre'] ?? '',
                    'pais'     => $_POST['pais'] ?? '',
                    'telefono' => $_POST['telefono'] ?? '',
                    'correo'   => $_POST['correo'] ?? '',
                    'avatar'   => $_POST['avatar'] ?? 'default.png',
                    'rol'      => $datos['rol'] ?? 'cliente'
                ];

                // 1º validar: si hay errores, salta al catch y no se guarda nada
                $u->validar($datos, $nuevo);

                // 2º si ha subido un avatar propio, lo guardamos
                if (isset($_FILES['avatar_propio']) && $_FILES['avatar_propio']['error'] == UPLOAD_ERR_OK) {
                    $datos['avatar'] = $u->subirAvatar($_FILES['avatar_propio'], $datos['username']);
                }

                // 3º guardar en usuarios.json
                $u->guardar($datos);

                // Si es nuevo, lo conectamos
                if ($nuevo) {
                    $_SESSION['user'] = $datos['username'];
                    $userName = $datos['username'];
                }
                $_SESSION['avatar'] = $datos['avatar'];
                $statusMsg = 'Datos guardados.';
            }
        } catch (Throwable $e) {
            $errorInfo = $e->getMessage();
        }

        // Si su avatar es uno subido por él, lo añadimos a la lista para que pueda verlo
        if (!empty($datos['avatar']) && !in_array($datos['avatar'], $avatares)) {
            $avatares[] = $datos['avatar'];
        }
        $conectado = isset($userName);

        // Bloque 2: vista
        if (!empty($paises)) {
            // Los errores de validación se muestran en la misma página
            if (!empty($errorInfo)) {
                $statusMsg = $errorInfo;
            }
            include ('templates/t_perfil.php');
        } else {
            if (empty($errorInfo)) {
                $errorInfo = 'Unknown error: no hay países';
            }
            include ('templates/t_error.php');
        }
    }

    // Página de generar pedido
    public function pedido() : void {
        $platos = [];
        $errorInfo = '';
        $userName = $this->userName;
        $statusMsg = '';
        $factura = [];
        $totalFactura = 0;

        // Bloque 1: modelo
        try {
            include_once "model/Menu.php";
            include_once "model/Pedido.php";
            $m = new Menu();
            $platos = $m->getAll();

            // Botón "Comprobar ofertas"
            if (isset($_POST['boton']) && $_POST['boton'] == 'comprobar') {
                // Guardamos lo que ha escrito para no perderlo
                $_SESSION['cantidades'] = $_POST['cantidad'] ?? [];
                // Borramos el resumen anterior
                unset($_SESSION['lineas'], $_SESSION['total']);

                $pedido = new Pedido();
                $pedido->comprobar($platos, $_SESSION['cantidades']);
                $_SESSION['lineas'] = $pedido->getAll();
                $_SESSION['total'] = $pedido->getTotal();
                $statusMsg = 'Pedido comprobado.';
            }

            // Botón "Finalizar pedido"
            if (isset($_POST['boton']) && $_POST['boton'] == 'finalizar') {
                // Tiene que haber un pedido comprobado
                if (empty($_SESSION['lineas'])) {
                    throw new Exception("Primero tienes que comprobar el pedido.");
                }

                // El usuario tiene que tener datos de contacto
                include_once "model/Usuario.php";
                $u = new Usuario();
                $info = $u->getUserInfo($this->userName);
                if (empty($info['telefono']) || empty($info['correo'])) {
                    throw new Exception("No tienes datos de contacto. Rellena tu perfil.");
                }

                // Guardamos en pedidos.csv: usuario, fecha y hora, total
                $pedido = new Pedido();
                $pedido->guardar([$this->userName, date("Y-m-d H:i:s"), $_SESSION['total']]);

                // Preparamos la factura y borramos el pedido de la sesión
                $factura = $_SESSION['lineas'];
                $totalFactura = $_SESSION['total'];
                unset($_SESSION['cantidades'], $_SESSION['lineas'], $_SESSION['total']);
                $statusMsg = 'Pedido finalizado. ¡Gracias!';
            }
        } catch (Throwable $e) {
            $errorInfo = $e->getMessage();
        }

        // Recuperamos de la sesión el pedido guardado(si lo hay)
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

    // Página de gestión de carta (solo administrador): tabla editable de menu.csv
    public function carta() : void {
        $platos = [];
        $nuevos = [];
        $errorInfo = '';
        $userName = $this->userName;
        $statusMsg = '';

        // Bloque 1: modelo
        try {
            include_once "model/Menu.php";
            $m = new Menu();
            $platos = $m->getAll();

            // Botón "Guardar"
            if (isset($_POST['guardar'])) {
                $secciones = $_POST['seccion'] ?? [];

                foreach ($secciones as $i => $seccion) {
                    $plato = [
                        'seccion'        => $seccion,
                        'nombre'         => $_POST['nombre'][$i] ?? '',
                        'precio'         => $_POST['precio'][$i] ?? '',
                        'imagen'         => $_POST['imagen'][$i] ?? '',
                        'alergenosTexto' => $_POST['alergenos'][$i] ?? ''
                    ];

                    // Está marcado "Eliminar"?
                    $eliminar = isset($_POST['eliminar'][$i]);

                    // Es la fila nueva y está vacía?
                    $nuevaVacia = ($i === 'nuevo' && $plato['nombre'] == '' && $plato['precio'] == '' && $plato['imagen'] == '');

                    // Solo guardamos los platos que no se eliminan y no están vacíos
                    if (!$eliminar && !$nuevaVacia) {
                        $nuevos[] = $plato;
                    }
                }

                // Guardamos (si falta información, salta al catch y no se guarda nada)
                $m->guardar($nuevos);

                // Volvemos a leer la carta para mostrarla actualizada
                $m = new Menu();
                $platos = $m->getAll();
                $statusMsg = 'Carta guardada.';
            }
        } catch (Throwable $e) {
            $errorInfo = $e->getMessage();
            // Si no se ha podido guardar, mostramos lo que había escrito para que no lo pierda
            if (!empty($nuevos)) {
                $platos = $nuevos;
            }
        }

        // Bloque 2: vista
        if (!empty($platos)) {
            // Los errores al guardar se muestran en la misma página
            if (!empty($errorInfo)) {
                $statusMsg = $errorInfo;
            }
            include ('templates/t_carta.php');
        } else {
            if (empty($errorInfo)) {
                $errorInfo = 'Unknown error: no hay platos';
            }
            include ('templates/t_error.php');
        }
    }

    // Página de mejores clientes
    public function clientes() : void {
        $clientes = [];
        $errorInfo = '';
        $userName = $this->userName;
        $statusMsg = '';

        // Bloque 1: pedir los datos al modelo
        try {
            include_once "model/Pedido.php";
            $p = new Pedido();
            $clientes = $p->mejoresClientes();
            if (empty($clientes)) {
                $statusMsg = 'Todavía no hay ningún pedido.';
            }
        } catch (Throwable $e) {
            $errorInfo = $e->getMessage();
        }

        // Bloque 2: mostrar una de las dos vistas
        if (empty($errorInfo)) {
            include ('templates/t_clientes.php');
        } else {
            include ('templates/t_error.php');
        }
    }

    public function showActionNotDefinedError() : void {
        $errorInfo = 'Acción no definida';
        $userName = $this->userName;
        $statusMsg = '';
        include ('templates/t_error.php');
    }

    public function showMethodError(string $methodName) : void {
        $errorInfo = 'Página no encontrada';
        $userName = $this->userName;
        $statusMsg = '';
        include ('templates/t_error.php');
    }

    public function userNotAllowed() : void {
        $errorInfo = 'No tienes permiso para entrar en esta página. Conéctate primero.';
        $userName = $this->userName;
        $statusMsg = '';
        include ('templates/t_error.php');
    }

    // Conectar: comprueba usuario y contraseña en usuarios.json
    public function login() : void {
        $userName = null;
        $statusMsg = '';
        $errorInfo = '';

        if (!isset($this->params['user']) || !isset($this->params['pass'])) {
            $errorInfo = 'Falta el usuario o la contraseña';
        } else {
            $user = $this->params['user'];
            $pass = $this->params['pass'];

            // Bloque 1: modelo
            try {
                include_once "model/Usuario.php";
                $u = new Usuario();
                if ($u->validateUserPass($user, $pass)) {
                    $_SESSION['user'] = $user;
                    // Guardamos su avatar para mostrarlo en la cabecera
                    $_SESSION['avatar'] = $u->getUserInfo($user)['avatar'] ?? 'default.png';
                    $userName = $user;
                } else {
                    $statusMsg = 'Usuario o contraseña incorrectos.';
                }
            } catch (Throwable $e) {
                $errorInfo = $e->getMessage();
            }
        }

        // Bloque 2: vista
        if (empty($errorInfo)) {
            include ('templates/t_landing.php');
        } else {
            include ('templates/t_error.php');
        }
    }

    // Desconectar: se borra toda la sesión (también el pedido sin finalizar)
    public function logout() : void {
        session_destroy();
        unset($_SESSION['user'], $_SESSION['avatar']);
        $userName = null;
        $statusMsg = "Te has desconectado.";
        
        include ('templates/t_landing.php');
    }
}