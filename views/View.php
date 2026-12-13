<?php

class View {
    protected string $restaurante;
    protected int $anio;

    // Secciones de la carta, en el orden en que se muestran
    private array $secciones = ["Nigiri", "Maki", "Temaki", "Sashimi", "Otros", "Bebida"];

    function __construct() {
        $this->restaurante = 'Sushi Zen';
        $this->anio = 2026;
    }
    
    function htmlStart(string $lang) : string {
        return "<html lang='$lang'>";
    }

    function htmlEnd() : string {
        return "
</html>";
    }

    function head(string $title) : string {
        return "
    <head>
        <meta http-equiv=\"Content-Type\" content=\"text/html;\" charset=\"utf-8\">
        <link href=\"https://fonts.googleapis.com/css2?family=Zen+Maru+Gothic:wght@400;700&display=swap\" rel=\"stylesheet\">
        <link href=\"css/estilos.css?v=4\" rel=\"stylesheet\">
        <title>{$this->restaurante} - {$title}</title>
    </head>
        ";
    }

    function bodyStart() : string {
        return "
    <body>";
    }

    function bodyEnd() : string {
        return "
    </body>";
    }

    // Banner con el nombre del restaurante, título de la página y formulario de conexión
    function header(string $title, ?string $userName=null) : string {
        $ret = "
        <header class=\"py-3\">
            <h1>{$this->restaurante}</h1>
            <h2>$title</h2>
";
            if(isset($userName)) {
                // Conectado: avatar, nombre y botón de desconectar
                $avatar = $_SESSION['avatar'] ?? 'default.png';
                $ret .= "
                <form class=\"input-group w-50\">
                    <span class=\"input-group-text\"><img src=\"img/avatares/$avatar\" alt=\"Avatar\" width=\"32\" height=\"32\"></span>
                    <input class=\"form-control\" type=\"text\" readonly disabled value=\"$userName\">
                    <button type=\"submit\" class=\"btn btn-light\" name=\"action\" value=\"logout\">Desconectar</button>
                </form>";
            } else {
                // Sin conectar: formulario de conexión
                $ret .= "
                <form class=\"input-group w-50\">
                    <input class=\"form-control\" type=\"text\" name=\"user\" placeholder=\"Usuario\">
                    <input class=\"form-control\" type=\"password\" name=\"pass\" placeholder=\"Contraseña\">
                    <button type=\"submit\" class=\"btn btn-light\" name=\"action\" value=\"login\">Conectar</button>
                </form>";
            }
        $ret .= "
        </header>";
        return $ret;
    }

    function mainStart(string $class='') : string {
        $realClass = (!empty($class)) ? " class='$class'" : '';
        return "
        <main{$realClass}>";
    }

    function mainEnd() : string {
        return "
        </main>";
    }

    function divStart(string $content='', string $class='') : string {
        $realClass = (!empty($class)) ? " class='$class'" : '';
        return "
            <div{$realClass}>
            $content
            ";
    }

    function divEnd() : string {
        return "
            </div>";
    }

    public function actionHref(string $text, string $actionName, bool $btn=false) : string {
        $class = $btn ? 'btn btn-outline-dark' : '';
        $href = "index.php?action={$actionName}";
        return $this->href($text, $href, $class);
    }

    // Formulario del perfil: datos del usuario, país y avatar
    function formPerfil(array $datos, array $paises, array $avatares, bool $conectado) : string {
        // Datos guardados (o vacío si es un usuario nuevo)
        $username = htmlspecialchars($datos['username'] ?? '');
        $password = htmlspecialchars($datos['password'] ?? '');
        $nombre   = htmlspecialchars($datos['nombre'] ?? '');
        $telefono = htmlspecialchars($datos['telefono'] ?? '');
        $correo   = htmlspecialchars($datos['correo'] ?? '');
        $paisElegido   = $datos['pais'] ?? '';
        $avatarElegido = $datos['avatar'] ?? 'default.png';

        $phtml = "
            <form action='index.php?action=perfil' method='post' enctype='multipart/form-data'
                  class='mx-auto text-start mt-3' style='max-width: 500px;'>";

        // Usuario: si está conectado se ve, pero no se puede cambiar
        if ($conectado) {
            $phtml .= "
                <label class='form-label'>Usuario (no se puede cambiar):</label>
                <input class='form-control mb-2' type='text' value='$username' disabled>";
        } else {
            $phtml .= "
                <label class='form-label' for='username'>Usuario:</label>
                <input class='form-control mb-2' type='text' name='username' id='username' value='$username'>";
        }

        // Contraseña para poder cambiarla
        $phtml .= "
                <label class='form-label' for='password'>Contraseña:</label>
                <input class='form-control mb-2' type='text' name='password' id='password' value='$password'>

                <label class='form-label' for='nombre'>Nombre completo:</label>
                <input class='form-control mb-2' type='text' name='nombre' id='nombre' value='$nombre'>

                <label class='form-label' for='pais'>País:</label>
                <select class='form-select mb-2' name='pais' id='pais'>";

        // Desplegable de países: marcamos el que tenía guardado
        foreach ($paises as $p) {
            $seleccionado = ($p == $paisElegido) ? 'selected' : '';
            $phtml .= "<option value='$p' $seleccionado>$p</option>";
        }

        $phtml .= "
                </select>

                <label class='form-label' for='telefono'>Teléfono:</label>
                <input class='form-control mb-2' type='text' name='telefono' id='telefono' value='$telefono'>

                <label class='form-label' for='correo'>Correo:</label>
                <input class='form-control mb-2' type='text' name='correo' id='correo' value='$correo'>

                <p class='mt-3 mb-1'>Elige tu avatar:</p>
                <p>";

        // Un botón de opción por cada avatar con su imagen
        foreach ($avatares as $a) {
            $marcado = ($a == $avatarElegido) ? 'checked' : '';
            $phtml .= "
                    <label class='me-2'>
                        <input type='radio' name='avatar' value='$a' $marcado>
                        <img src='img/avatares/$a' alt='$a' width='50' height='50'>
                    </label>";
        }

        $phtml .= "
                </p>
                <label class='form-label' for='avatar_propio'>O sube el tuyo (png, jpg o gif):</label>
                <input class='form-control mb-3' type='file' name='avatar_propio' id='avatar_propio'>

                <button type='submit' name='guardar' value='1' class='btn btn-outline-dark'>Guardar datos</button>
            </form>";
        return $phtml;
    }

    // Imágenes de los alérgenos de un plato
    private function imagenesAlergenos(array $alergenos, int $ancho) : string {
        $phtml = '';
        foreach ($alergenos as $a) {
            $nombreFichero = str_replace(" ", "_", $a);
            $phtml .= "<img src='img/ale_{$nombreFichero}.png' alt='$a' title='$a' width='$ancho'> ";
        }
        return $phtml;
    }

    // Gestión de carta: tabla editable con todos los platos y una fila para añadir uno nuevo
    function formCarta(array $platos) : string {
        $phtml = "
            <form action='index.php?action=carta' method='post'>
            <table class='table table-striped align-middle'>
                <thead>
                    <tr>
                        <th>Foto</th>
                        <th>Sección</th>
                        <th>Nombre</th>
                        <th>Precio</th>
                        <th>Fichero de imagen</th>
                        <th>Alérgenos (del CSV)</th>
                        <th>Eliminar</th>
                    </tr>
                </thead>
                <tbody>";

        // Una fila por cada plato
        foreach ($platos as $i => $p) {
            $phtml .= $this->filaCarta((string) $i, $p);
        }

        // Fila vacía para añadir un plato nuevo
        $phtml .= $this->filaCarta('nuevo', []);

        $phtml .= "
                </tbody>
            </table>
            <button type='submit' name='guardar' value='1' class='btn btn-outline-dark'>Guardar</button>
            </form>";
        return $phtml;
    }

    // Una fila de la tabla editable de la carta
    private function filaCarta(string $i, array $p) : string {
        $nombre    = htmlspecialchars($p['nombre'] ?? '');
        $precio    = htmlspecialchars($p['precio'] ?? '');
        $imagen    = htmlspecialchars($p['imagen'] ?? '');
        $alergenos = htmlspecialchars($p['alergenosTexto'] ?? '');
        $seccionElegida = $p['seccion'] ?? '';

        // Desplegable de secciones, con la del plato marcada
        $opciones = "<option value=''>--</option>";
        foreach ($this->secciones as $s) {
            $seleccionado = ($s == $seccionElegida) ? 'selected' : '';
            $opciones .= "<option value='$s' $seleccionado>$s</option>";
        }

        // La fila nueva no tiene foto ni casilla de eliminar
        if ($i == 'nuevo') {
            $foto = "Nuevo plato:";
            $eliminar = "";
        } else {
            $foto = "<img src='img/$imagen' alt='$nombre' width='40'>";
            $eliminar = "<input type='checkbox' name='eliminar[$i]' value='1'>";
        }

        return "
                    <tr>
                        <td>$foto</td>
                        <td><select name='seccion[$i]' class='form-select form-select-sm'>$opciones</select></td>
                        <td><input type='text' name='nombre[$i]' value='$nombre' class='form-control form-control-sm'></td>
                        <td><input type='text' name='precio[$i]' value='$precio' size='5' class='form-control form-control-sm'></td>
                        <td><input type='text' name='imagen[$i]' value='$imagen' class='form-control form-control-sm'></td>
                        <td><input type='text' name='alergenos[$i]' value='$alergenos' class='form-control form-control-sm'></td>
                        <td>$eliminar</td>
                    </tr>";
    }

    // Formulario del pedido: platos agrupados por sección, con su cantidad
    function formPedido(array $platos, array $cantidades, bool $comprobado) : string {
        $phtml = "
            <form action='index.php?action=pedido' method='post'>";

        // Recorremos las secciones en orden, y dentro de cada una sus platos
        foreach ($this->secciones as $seccion) {
            $phtml .= "<h3>$seccion</h3>";

            foreach ($platos as $i => $p) {
                if ($p['seccion'] == $seccion) {
                    $imgAlergenos = $this->imagenesAlergenos($p['alergenos'], 25);

                    // Cantidad que escribió antes; si no hay, 0
                    $valor = htmlspecialchars($cantidades[$i] ?? '0');

                    $phtml .= "
                <p>
                    <img src='img/{$p['imagen']}' alt='{$p['nombre']}' width='60'>
                    {$p['nombre']} - {$p['precio']} € $imgAlergenos
                    <input type='text' name='cantidad[$i]' value='$valor' size='3'>
                </p>";
                }
            }
        }

        // "Comprobar ofertas" siempre; "Finalizar pedido" solo si ya se ha comprobado
        $phtml .= "<button type='submit' name='boton' value='comprobar' class='btn btn-outline-dark'>Comprobar ofertas</button> ";
        if ($comprobado) {
            $phtml .= "<button type='submit' name='boton' value='finalizar' class='btn btn-outline-dark'>Finalizar pedido</button>";
        }
        $phtml .= "</form>";
        return $phtml;
    }

    // Resumen del pedido comprobado
    function resumenPedido(array $lineas, float $total) : string {
        if (empty($lineas)) {
            return '';
        }
        $phtml = "
            <h3>Resumen del pedido</h3>
            <table class='table'>
                <tr>
                    <th>Plato</th>
                    <th>Cantidad</th>
                    <th>Ofertas</th>
                    <th>Importe</th>
                </tr>";
        foreach ($lineas as $l) {
            $importe = sprintf("%.2f", $l['importe']);
            $oferta = $l['oferta'] ?? '';
            $phtml .= "
                <tr>
                    <td>{$l['nombre']}</td>
                    <td>{$l['cantidad']}</td>
                    <td>$oferta</td>
                    <td>$importe €</td>
                </tr>";
        }
        $totalTexto = sprintf("%.2f", $total);
        $phtml .= "
                <tr>
                    <th colspan='3'>Total</th>
                    <th>$totalTexto €</th>
                </tr>
            </table>";
        return $phtml;
    }

    // Factura del pedido finalizado, con los importes en formato ticket
    function factura(array $lineas, float $total) : string {
        if (empty($lineas)) {
            return '';
        }
        $phtml = "
            <h3>Factura</h3>
            <table class='table'>
                <tr>
                    <th>Plato</th>
                    <th>Cantidad</th>
                    <th>Ofertas</th>
                    <th style='text-align: right;'>Importe</th>
                </tr>";
        foreach ($lineas as $l) {
            $importe = sprintf("%'#7.2f €", $l['importe']);
            $oferta = $l['oferta'] ?? '';
            $phtml .= "
                <tr>
                    <td>{$l['nombre']}</td>
                    <td>{$l['cantidad']}</td>
                    <td>$oferta</td>
                    <td style='text-align: right;'>$importe</td>
                </tr>";
        }
        $totalTicket = sprintf("%'#7.2f €", $total);
        $phtml .= "
                <tr>
                    <th colspan='3'>Total</th>
                    <th style='text-align: right;'>$totalTicket</th>
                </tr>
            </table>";
        return $phtml;
    }

    // Tabla de mejores clientes: posición, cliente y total gastado
    function tablaClientes(array $clientes) : string {
        if (empty($clientes)) {
            return '';
        }
        $phtml = "
            <table class='table table-striped'>
                <thead>
                    <tr>
                        <th>Puesto</th>
                        <th>Cliente</th>
                        <th>Total gastado</th>
                    </tr>
                </thead>
                <tbody>";
        $puesto = 1;
        foreach ($clientes as $usuario => $gastado) {
            $gastadoTexto = sprintf("%.2f €", $gastado);
            $phtml .= "
                    <tr>
                        <td>$puesto</td>
                        <td>$usuario</td>
                        <td>$gastadoTexto</td>
                    </tr>";
            $puesto++;
        }
        $phtml .= "
                </tbody>
            </table>";
        return $phtml;
    }

    public function href(string $text, string $href, string $class='link') : string {
        if(empty($href)) {
            $href = $text;
        }
        $phtml = "<a";
        if(!empty($class)) {
            $phtml .= " class='$class'";
        }
        $phtml .= " href=\"$href\">{$text}</a>";
        return $phtml;
    }

    function checkShowStatusDiv(?string $statusMsg) : string {
        $phtml = '';
        if(!empty($statusMsg)) {
            $phtml = "
            <div class='status'>$statusMsg</div>
            ";
        }
        return $phtml;
    }

    // Pie con el copyright del restaurante
    function footer() : string {
        return "
        <footer>
            &copy; {$this->anio} {$this->restaurante}. Todos los derechos reservados.
        </footer>";
    }
}