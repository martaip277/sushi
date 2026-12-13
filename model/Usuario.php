<?php
include_once "model/Modelo.php";

// Los usuarios de la aplicación: hereda de Modelo
class Usuario extends Modelo {
    private string $fichero = "data/usuarios.json";
    private string $ficheroPaises = "data/paises.csv";
    private string $carpetaAvatares = "img/avatares/";

    // Al crear un Usuario, se lee usuarios.json
    public function __construct() {
        if (!file_exists($this->fichero)) {
            throw new Exception("No se encuentra el fichero de usuarios.");
        }

        // Leemos el fichero entero y lo convertimos en un array 
        $texto = file_get_contents($this->fichero);
        $usuarios = json_decode($texto, true);

        if (!is_array($usuarios)) {
            throw new Exception("El fichero de usuarios está mal escrito.");
        }
        $this->data = $usuarios;
    }

    // Comprueba si el usuario y la contraseña son correctos
    public function validateUserPass(string $user, string $pass) : bool {
        $ret = false;
        foreach ($this->data as $d) {
            if ($d['username'] == $user && $d['password'] == $pass) {
                $ret = true;
            }
        }
        return $ret;
    }

    // Devuelve los datos de un usuario (o un array vacío si no existe)
    public function getUserInfo(string $user) : array {
        $ret = [];
        foreach ($this->data as $d) {
            if ($d['username'] == $user) {
                $ret = $d;
            }
        }
        return $ret;
    }

    // Lee los países de paises.csv (uno por línea)
    public function getPaises() : array {
        if (!file_exists($this->ficheroPaises)) {
            throw new Exception("No se encuentra el fichero de países.");
        }
        $paises = [];
        $f = fopen($this->ficheroPaises, "r");
        while (!feof($f)) {
            $linea = fgetcsv($f, null, ",", '"', "");
            if ($linea !== false && !empty($linea[0])) {
                $paises[] = $linea[0];
            }
        }
        fclose($f);
        return $paises;
    }

    // Avatares del sistema que se pueden elegir
    public function getAvatares() : array {
        return [
            "default.png",
            "avatar_onigiri.png",
            "avatar_nigiri.png",
            "avatar_daruma.png",
            "avatar_sakura.png",
            "avatar_fuji.png"
        ];
    }

    // Valida los datos del perfil. Si hay errores, lanza una excepción con todos
    public function validar(array $datos, bool $nuevo) : void {
        $errores = "";

        // Usuario: obligatorio, solo letras, números o _, y que no exista ya
        if ($datos['username'] == "") {
            $errores .= "Falta el usuario.<br>";
        } else if (!preg_match('/^[a-zA-Z0-9_]+$/', $datos['username'])) {
            $errores .= "El usuario solo puede tener letras, números o _.<br>";
        } else if ($nuevo && !empty($this->getUserInfo($datos['username']))) {
            $errores .= "Ese nombre de usuario ya existe.<br>";
        }

        // Obligatorios nombre y contreaseña
        if ($datos['password'] == "") {
            $errores .= "Falta la contraseña.<br>";
        }
        if ($datos['nombre'] == "") {
            $errores .= "Falta el nombre.<br>";
        }

        // País: tiene que ser uno de la lista
        if (!in_array($datos['pais'], $this->getPaises())) {
            $errores .= "Elige un país de la lista.<br>";
        }

        // Teléfono: 9 cifras empezando por 6, 7 o 9
        if (!preg_match('/^[679][0-9]{8}$/', $datos['telefono'])) {
            $errores .= "El teléfono debe tener 9 cifras y empezar por 6, 7 o 9.<br>";
        }

        // Correo: x@y.z, con letras, números, puntos o guiones bajos
        if (!preg_match('/^[a-zA-Z0-9._]+@[a-zA-Z0-9._]+\.[a-zA-Z0-9._]+$/', $datos['correo'])) {
            $errores .= "El correo debe tener la forma x@y.z.<br>";
        }

        if ($errores != "") {
            throw new Exception($errores);
        }
    }

    // Guarda el avatar que ha subido el usuario y devuelve el nombre del fichero
    public function subirAvatar(array $fichero, string $username) : string {
        // Solo se admiten imágenes
        $extension = strtolower(pathinfo($fichero['name'], PATHINFO_EXTENSION));
        if ($extension != "png" && $extension != "jpg" && $extension != "jpeg" && $extension != "gif") {
            throw new Exception("El avatar tiene que ser una imagen png, jpg o gif.");
        }

        // Se guarda con el nombre del usuario, por ejemplo marta.png
        $nombre = $username . "." . $extension;
        if (!move_uploaded_file($fichero['tmp_name'], $this->carpetaAvatares . $nombre)) {
            throw new Exception("No se ha podido subir el avatar.");
        }
        return $nombre;
    }

    // Redefine el guardar() de Modelo: guarda un usuario en usuarios.json
    // Si el usuario ya existe, se sustituyen sus datos; si no, se añade
    public function guardar(array $datos) : void {
        $encontrado = false;
        foreach ($this->data as $i => $d) {
            if ($d['username'] == $datos['username']) {
                $this->data[$i] = $datos;
                $encontrado = true;
            }
        }
        if (!$encontrado) {
            $this->data[] = $datos;
        }

        // Convertimos el array en texto JSON y lo escribimos en el fichero
        $texto = json_encode($this->data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        if (file_put_contents($this->fichero, $texto) === false) {
            throw new Exception("No se han podido guardar los datos del usuario.");
        }
    }
}