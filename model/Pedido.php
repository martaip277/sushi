<?php
include_once "model/Modelo.php";

// El pedido actual: hereda de Modelo
class Pedido extends Modelo {
    private float $total = 0;

    // Crea el pedido con los platos de la carta y las cantidades del formulario
    public function __construct(array $platos, array $cantidades) {
        $errores = "";

        foreach ($platos as $i => $p) {
            $cantidad = $cantidades[$i] ?? "0";
            if ($cantidad == "") {
                $cantidad = "0";
            }

            // La cantidad tiene que ser un número entero
            if (!ctype_digit($cantidad)) {
                $errores .= "{$p['seccion']} {$p['nombre']}: la cantidad debe ser un número.<br>";
                continue;
            }
            $cantidad = (int) $cantidad;

            // Si no ha pedido este plato, pasamos al siguiente
            if ($cantidad == 0) {
                continue;
            }

            $seccion = $p['seccion'];

            // Sushi: por parejas y como máximo 24
            if ($seccion == "Nigiri" || $seccion == "Maki" || $seccion == "Temaki") {
                if ($cantidad % 2 != 0) {
                    $errores .= "$seccion {$p['nombre']}: se pide por parejas.<br>";
                }
                if ($cantidad > 24) {
                    $errores .= "$seccion {$p['nombre']}: máximo 24 piezas.<br>";
                }
            }

            // Sashimi: como máximo 24
            if ($seccion == "Sashimi" && $cantidad > 24) {
                $errores .= "Sashimi {$p['nombre']}: máximo 24 piezas.<br>";
            }

            // Guardamos la línea del pedido
            $importe = (float) $p['precio'] * $cantidad;
            $this->data[] = [
                'seccion'  => $seccion,
                'nombre'   => $p['nombre'],
                'precio'   => (float) $p['precio'],
                'cantidad' => $cantidad,
                'importe'  => $importe
            ];
            $this->total += $importe;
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
}