<?php
    class ArrayTaller {
        private $data = [];

        public function __construct() {
                $this->data = [
                    ['id' => 1, 'nombre' => 'MiTaller', 'direccion' => 'Calle Falsa', 'tlf' => '1234'],
                    ['id' => 2, 'nombre' => 'MiOtroTaller', 'direccion' => 'Calle de atrás', 'tlf' => '1234']
            ];
        }
        
        public function __get(string $name) : mixed {
            if(property_exists($this, $name)) {
                return $this->$name;
            } else {
                throw new Exception("Property not found");
            }
        }
    }