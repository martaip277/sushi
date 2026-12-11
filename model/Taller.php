<?php
class Taller {
    private $data = [];

    public function __construct() {
        include_once "model/ArrayTaller.php";
        $taller = new ArrayTaller();
        $this->data = $taller->data;
    }

    public function getAll() : array { //READ ALL
        
        return $this->data; //SELECT *
    }

    public function getOne(string $filter) : array { //READ BY FILTER
        $ret = [];
        foreach($this->data as $d) { //SELECT * WHERE FILTER
            if($d['id'] == $filter) {
                $ret = $d;
                break;
            }
        }
        if(empty($ret)) {
            throw new Exception("Garage id $filter not found");
        }
        return $ret;
    }
}