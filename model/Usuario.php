<?php

class Usuario {
    private array $data;

    public function __construct() {
        include_once "model/ArrayUsuario.php";
        $user = new ArrayUsuario();
        $this->data = $user->data;
    }

    public function validateUserPass(string $user, string $pass) : bool { //para login
        
        $ret = false;
        foreach($this->data as $d) {
            if(($d['user'] == $user) && ($d['pass'] == $pass)) {
                $ret = true;
                break;
            }
        }
        return $ret;
    }

    public function getUserInfo(string $user) : array { //para action
        
        $ret = [];
        foreach($this->data as $d) {
            if(($d['user'] == $user)) {
                $ret = $d;
                break;
            }
        }
        return $ret;
    }
    
}