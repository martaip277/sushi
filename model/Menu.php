<?php
include_once "model/Modelo.php";

// La carta del restaurante: hereda de Modelo
class Menu extends Modelo {
    private string $fichero = "data/menu.csv";

    // Al crear un Menu, se lee menu.csv
    public function __construct() {
        if (!file_exists($this->fichero)) {
            throw new Exception("No se encuentra el fichero de la carta");
        }

        $f = fopen($this->fichero, "r");
        while (!feof($f)) {
            // Separador: tabulador "\t"
            $linea = fgetcsv($f, null, "\t", '"', "");

            // Solo las líneas que tienen al menos sección, nombre, precio e imagen
            if ($linea !== false && isset($linea[3])) {
                $seccion = $linea[0];
                $nombre = $linea[1];
                $alergenosTexto = $linea[4] ?? '';

                // Los alérgenos vienen en un texto: "gluten, soja"
                // Los separamos en un array: ["gluten", "soja"]
                $alergenos = [];
                if (!empty($alergenosTexto)) {
                    $alergenos = explode(", ", $alergenosTexto);
                }

                // Alérgenos que el enunciado dice que llevan siempre
                $alergenos = $this->alergenosAutomaticos($seccion, $nombre, $alergenos);

                $this->data[] = [
                    'seccion'        => $seccion,
                    'nombre'         => $nombre,
                    'precio'         => $linea[2],
                    'imagen'         => $linea[3],
                    'alergenos'      => $alergenos,       // para mostrar (con los automáticos)
                    'alergenosTexto' => $alergenosTexto   // tal como viene en el CSV
                ];
            }
        }
        fclose($f);

        if (empty($this->data)) {
            throw new Exception("La carta está vacía");
        }
    }

    // Añade los alérgenos que el sushi y el sashimi llevan siempre
    private function alergenosAutomaticos(string $seccion, string $nombre, array $alergenos) : array {
        // Solo para sushi (nigiri, maki, temaki) y sashimi
        if ($seccion == "Nigiri" || $seccion == "Maki" || $seccion == "Temaki" || $seccion == "Sashimi") {

            // Todos llevan sulfitos
            $alergenos[] = "sulfitos";

            // Salmón, atún y anguila llevan pescado
            if (str_contains($nombre, "Salmón") || str_contains($nombre, "Atún") || str_contains($nombre, "Anguila")) {
                $alergenos[] = "pescado";
            }

            // Langostino y cangrejo llevan crustáceos
            if (str_contains($nombre, "Langostino") || str_contains($nombre, "Cangrejo")) {
                $alergenos[] = "crustáceos";
            }
        }

        // Quitamos los repetidos, por si el CSV ya los traía
        return array_values(array_unique($alergenos));
    }
}