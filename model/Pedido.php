<?php
include_once "model/Modelo.php";

// El pedido actual: hereda de Modelo
class Pedido extends Modelo {
    private float $total = 0;
    private string $fichero = "data/pedidos.csv";

    // Comprueba el pedido con los platos de la carta y las cantidades del formulario
    public function comprobar(array $platos, array $cantidades) : void {
        $errores = "";

        // Para las ofertas: empezamos con un número alto y luego nos quedamos con el menor
        $bandejasNigiri = 99;
        $precioBandejaNigiri = 0;
        $bandejasMaki = 99;
        $precioBandejaMaki = 0;

        foreach ($platos as $i => $p) {
            // Convertimos lo escrito en un número entero (si no es un número, vale 0)
            $cantidad = (int) ($cantidades[$i] ?? 0);
            $seccion = $p['seccion'];

            // OFERTAS: cuántas bandejas se pueden hacer con este sabor
            if ($seccion == "Nigiri") {
                $bandejas = (int) ($cantidad / 2);      // 2 de cada sabor por bandeja
                if ($bandejas < $bandejasNigiri) {
                    $bandejasNigiri = $bandejas;
                }
                $precioBandejaNigiri += $p['precio'] * 2;
            }
            if ($seccion == "Maki") {
                $bandejas = (int) ($cantidad / 8);      // 8 de cada sabor por bandeja
                if ($bandejas < $bandejasMaki) {
                    $bandejasMaki = $bandejas;
                }
                $precioBandejaMaki += $p['precio'] * 8;
            }

            // Solo miramos los platos que ha pedido
            if ($cantidad > 0) {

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

                // Guardamos la línea del pedido
                $importe = $p['precio'] * $cantidad;
                $this->data[] = [
                    'nombre'   => $seccion . " " . $p['nombre'],
                    'cantidad' => $cantidad,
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

        // OFERTAS: añadimos el descuento como una línea en negativo
        if ($precioBandejaNigiri > 0 && $bandejasNigiri > 0) {
            $descuento = $bandejasNigiri * $precioBandejaNigiri * 0.25;
            $this->data[] = [
                'nombre'   => "Bandeja de nigiri (25 % dto.)",
                'cantidad' => $bandejasNigiri,
                'importe'  => -$descuento
            ];
            $this->total -= $descuento;
        }
        if ($precioBandejaMaki > 0 && $bandejasMaki > 0) {
            $descuento = $bandejasMaki * $precioBandejaMaki * 0.25;
            $this->data[] = [
                'nombre'   => "Bandeja de maki (25 % dto.)",
                'cantidad' => $bandejasMaki,
                'importe'  => -$descuento
            ];
            $this->total -= $descuento;
        }
    }

    // Devuelve el total del pedido
    public function getTotal() : float {
        return $this->total;
    }

    // Redefine el guardar() de Modelo: añade una línea a pedidos.csv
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

        // Ordenamos de mayor a menor gasto, conservando el nombre de cada cliente
        arsort($gastos);
        return $gastos;
    }
}