<?php

class View {
    protected string $initials;
    protected string $date;
    protected string $version;
    protected string $bs_css;
    protected string $bs_js;

    function __construct() {

        $this->initials = 'AMT';
        $this->date = '2026/12/03';
        $this->version = '0.0.3.1';
        $this->bs_css = "https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css";
        $this->bs_js = "https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js";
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
        <link href=\"{$this->bs_css}\" rel=\"stylesheet\">
        <link href=\"https://fonts.googleapis.com/css2?family=Zen+Maru+Gothic:wght@400;700&display=swap\" rel=\"stylesheet\">
        <link href=\"css/estilos.css?v=2\" rel=\"stylesheet\">
        <title>{$title}</title>
    </head>
        ";
    }

    function bodyStart() : string {
        return "
    <body>";
    }

    function bodyEnd() : string {
        return "
        <script src=\"{$this->bs_js}\"></script>
    </body>";
    }

    function header(string $title, ?string $userName=null) : string {
        $ret = "
        <header class=\"justify-content-center py-3\">
            <h1>$title</h1>
";
            if(isset($userName)) {
                $ret .= "
                <form class=\"input-group w-50\">
                    <input class=\"form-control\" type=\"text\" readonly disabled value=\"$userName\">
                    <button type=\"submit\" class=\"btn btn-outline-primary\" name=\"action\" value=\"logout\">Desconectar</button>
                </form>";
            } else {
                $ret .= "
                <form class=\"input-group w-25\">
                    <input class=\"form-control\" type=\"text\" name=\"user\">
                    <input class=\"form-control\" type=\"text\" name=\"pass\">
                    <button type=\"submit\" class=\"btn btn-outline-primary\" name=\"action\" value=\"login\">Conectar</button>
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

    function formStart() : string {
        return "
            <form class='input-group w-50'>";
    }

    function formEnd() : string {
        return "
            </form>";
    }

    function select(array $data_as_key_value, string $name) : string {
        $phtml = "
                <select name='$name' class='form-select'>";
        foreach($data_as_key_value as $k => $v) {
        $phtml .= "
                    <option value='$k'>$v</option>";

        }
        $phtml .= "
                </select>";
        return $phtml;
    }

    function actionButton(string $label, string $actionName) : string {
        return "
                <button class='btn btn-outline-danger' type='submit' name='action' value='$actionName'>$label</button>";
    }

    public function actionHref(string $text, string $actionName, bool $btn=false) : string {
        $class = $btn ? 'btn btn-outline-dark' : '';
        $href = "index.php?action={$actionName}";
        return $this->href($text, $href, $class);
    }

    function infoBox(array $info, string $title="Info") : string {
        $phtml = "
            <table class='table table-striped'>
                <thead>
                    <tr>
                        <th>$title</th>
                    </tr>
                </thead>
                <tbody>";
            foreach($info as $i) {
                if(!is_string($i) && !is_numeric($i)) {
                    $i = '';
                }
                $phtml .= "
                    <tr>
                        <td>$i</td>
                    </tr>";
            }
        $phtml .= "
                </tbody>
            </table>";
        return $phtml;
    }

    // Tabla con los platos de la carta
    function tablaPlatos(array $platos) : string {
        $phtml = "
            <table class='table table-striped'>
                <thead>
                    <tr>
                        <th>Sección</th>
                        <th>Imagen</th>
                        <th>Nombre</th>
                        <th>Precio</th>
                        <th>Alérgenos</th>
                    </tr>
                </thead>
                <tbody>";
        foreach ($platos as $p) {

            // NUEVO: creamos una imagen por cada alérgeno del plato
            $imgAlergenos = '';
            foreach ($p['alergenos'] as $a) {
                // "frutos de cáscara" pasa a ser "frutos_de_cáscara"
                $nombreFichero = str_replace(" ", "_", $a);
                $imgAlergenos .= "<img src='img/ale_{$nombreFichero}.png' alt='$a' title='$a' width='30'> ";
            }

            $phtml .= "
                    <tr>
                        <td>{$p['seccion']}</td>
                        <td><img src='img/{$p['imagen']}' alt='{$p['nombre']}' width='60'></td>
                        <td>{$p['nombre']}</td>
                        <td>{$p['precio']} €</td>
                        <td>$imgAlergenos</td>
                    </tr>";
        }
        $phtml .= "
                </tbody>
            </table>";
        return $phtml;
    }

        // Formulario del pedido: platos agrupados por sección, con su cantidad
    function formPedido(array $platos) : string {
        $phtml = "
            <form action='index.php?action=pedido' method='post'>";

        $seccionActual = '';
        foreach ($platos as $i => $p) {

            // Si empieza una sección nueva, ponemos su título
            if ($p['seccion'] != $seccionActual) {
                $seccionActual = $p['seccion'];
                $phtml .= "
                <h3 class='mt-4'>$seccionActual</h3>";
            }

            // Imágenes de los alérgenos (igual que en la carta)
            $imgAlergenos = '';
            foreach ($p['alergenos'] as $a) {
                $nombreFichero = str_replace(" ", "_", $a);
                $imgAlergenos .= "<img src='img/ale_{$nombreFichero}.png' alt='$a' title='$a' width='25'> ";
            }

            // Una fila por plato, con la caja de cantidad
            $phtml .= "
                <div class='d-flex align-items-center gap-3 mb-2'>
                    <img src='img/{$p['imagen']}' alt='{$p['nombre']}' width='60'>
                    <span>{$p['nombre']} - {$p['precio']} €</span>
                    <span>$imgAlergenos</span>
                    <label for='cantidad$i'>Cantidad:</label>
                    <input type='text' name='cantidad[$i]' id='cantidad$i' value='0' size='3'>
                </div>";
        }

        $phtml .= "
                <button type='submit' name='boton' value='comprobar' class='btn btn-outline-primary mt-3'>Comprobar ofertas</button>
                <button type='submit' name='boton' value='finalizar' class='btn btn-outline-success mt-3'>Finalizar pedido</button>
            </form>";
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
        if(isset($statusMsg)) {
            $phtml = "
            <div class='status'>$statusMsg</div>
            ";
        }
        return $phtml;
    }

    function footer() : string {
        return "
        <div class=\"b-example-divider\"></div>
        <footer class=\"d-flex flex-wrap justify-content-center align-items-center py-3 my-4 border-top\">
            <span class=\"text-muted\">{$this->initials} {$this->date} Version {$this->version}</span>
        </footer>";
    }
}