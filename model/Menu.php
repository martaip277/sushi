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

                // Los alérgenos vienen en un texto: "gluten, soja"
                // Los separamos en un array: ["gluten", "soja"]
                $alergenos = [];
                if (!empty($linea[4])) {
                    $alergenos = explode(", ", $linea[4]);
                }

                $this->data[] = [
                    'seccion'   => $linea[0],
                    'nombre'    => $linea[1],
                    'precio'    => $linea[2],
                    'imagen'    => $linea[3],
                    'alergenos' => $alergenos
                ];
            }
        }
        fclose($f);

        if (empty($this->data)) {
            throw new Exception("La carta está vacía");
        }
    }
}