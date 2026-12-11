<?php
    class ArrayUsuario {
        private $data = [];

        public function __construct() {
                $this->data = [
                    ['user' => 'admin', 'pass' => '1234', 'role' => 'administrador'],
                    ['user' => 'marta', 'pass' => 'abcd', 'role' => 'cliente']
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