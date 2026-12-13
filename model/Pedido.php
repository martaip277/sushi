<?php
include_once "model/Modelo.php";

// El pedido actual hereda de Modelo
class Pedido extends Modelo {
    private float $total = 0;
    private string $fichero = "data/pedidos.csv";

    // Comprueba el pedido con los platos de la carta y las cantidades del formulario
    public function comprobar(array $platos, array $cantidades) : void {
        $errores = "";

        foreach ($platos as $i => $p) {
            // Convertimos lo escrito en un número entero (si no es un número, vale 0)
            $cantidad = (int) ($cantidades[$i] ?? 0);

            // Solo miramos los platos que ha pedido
            if ($cantidad > 0) {
                $seccion = $p['seccion'];

                // El sushi se pide por parejas
                if ($seccion == "Nigiri" || $seccion == "Maki" || $seccion == "Temaki") {
                    if ($cantidad % 2 != 0) {
                        $errores .= "{$p['nombre']}: el sushi se pide por parejas.<br>";
                    }
                }

                // Sushi y sashimi: como máximo 24
                if ($seccion != "Otros" && $seccion != "Bebida" && $cantidad > 24) {
                    $errores .= "{$p['nombre']}: máximo 24 piezas.<br>";
                }

                $importe = $p['precio'] * $cantidad;
                $oferta = "";

                // OFERTAS: cada 2 nigiris o cada 8 makis del mismo sabor son una bandeja, y esas piezas tienen un 25 % de descuento. Los temakis no tienen oferta.
                $piezasBandeja = 0;
                if ($seccion == "Nigiri") {
                    $piezasBandeja = 2;
                }
                if ($seccion == "Maki") {
                    $piezasBandeja = 8;
                }

                if ($piezasBandeja > 0) {
                    $bandejas = (int) ($cantidad / $piezasBandeja);
                    if ($bandejas > 0) {
                        $descuento = round($bandejas * $piezasBandeja * $p['precio'] * 0.25, 2);
                        $importe -= $descuento;
                        $oferta = "$bandejas bandeja(s). Descuento de " . sprintf("%.2f", $descuento) . " €";
                    }
                }

                // Guardamos la línea del pedido
                $this->data[] = [
                    'nombre'   => $seccion . " " . $p['nombre'],
                    'cantidad' => $cantidad,
                    'oferta'   => $oferta,
                    'importe'  => $importe
                ];
                $this->total += $importe;
            }
        }

        if ($errores != "") {
            throw new Exception($errores);
        }
        if (empty($this->data)) {
            throw new Exception("El pedido está vacío.");
        }
    }

    // Devuelve el total del pedido
    public function getTotal() : float {
        return $this->total;
    }

    // Redefine el guardar() de Modelo, añade una línea a pedidos.csv
    public function guardar(array $datos) : void {
        $f = fopen($this->fichero, "a");
        if ($f === false) {
            throw new Exception("No se ha podido guardar el pedido.");
        }
        fputcsv($f, $datos, ",", '"', "");
        fclose($f);
    }

    // Lee pedidos.csv y devuelve lo que ha gastado cada cliente, de mayor a menor
    public function mejoresClientes() : array {
        $gastos = [];

        // Si todavía no hay ningún pedido, no hay clientes
        if (!file_exists($this->fichero)) {
            return $gastos;
        }

        $f = fopen($this->fichero, "r");
        if ($f === false) {
            throw new Exception("No se han podido leer los pedidos.");
        }
        while (!feof($f)) {
            // Cada línea: usuario, fecha y hora, total
            $linea = fgetcsv($f, null, ",", '"', "");
            if ($linea !== false && isset($linea[2])) {
                $usuario = $linea[0];
                $importe = (float) $linea[2];

                // Si el cliente ya está, le sumamos; si no, lo creamos
                if (isset($gastos[$usuario])) {
                    $gastos[$usuario] += $importe;
                } else {
                    $gastos[$usuario] = $importe;
                }
            }
        }
        fclose($f);
        
        return $gastos;
    }
}