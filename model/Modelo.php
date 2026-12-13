<?php
// Clase madre de la que heredan Usuario, Menu y Pedido
class Modelo {
    protected array $data = [];

    // Devuelve todos los datos leídos
    public function getAll() : array {
        return $this->data;
    }

    // Cada clase hija lo redefine para guardar en su propio fichero
    public function guardar(array $datos) : void {
        throw new Exception("Método guardar no implementado");
    }
}