<?php

namespace Classes;

use stdClass;

class Session{
    //start
    public function __construct(){
        session_start();
        session_regenerate_id();
    }
    //set
    public static function set($key , $value){
        $_SESSION[$key] = $value;
    }
    //get
    public static function get($key){
        if(isset($_SESSION[$key])){
            return $_SESSION[$key];
           }else{
            return null;
        }
    }
    //unset
    public static function unset($key){
        if(isset($_SESSION[$key])){

        unset($_SESSION[$key]);
        
        }
     
    }
    //destroy
    public function destroy(){
        session_destroy();
    }

    public static function flash($key) {
    if (isset($_SESSION[$key])) {
        $data = $_SESSION[$key];
        unset($_SESSION[$key]);
        return $data;
    }
    return [];
}

}