<?php 
namespace Classes;

class Request {

    public function get($key) {
        return isset($_GET[$key]) ? $_GET[$key] : null;
    }

    public function post($key) {
        return isset($_POST[$key]) ? $_POST[$key] : null;
    }

    public function filter($value) {
        return trim(htmlspecialchars($value ,  ENT_QUOTES, 'UTF-8'));
    }

    public static function redirect($path) {
        header("Location: $path");
        exit; 
    }

    public function check($method, $key) {
        if ($method === 'get') return isset($_GET[$key]);
        if ($method === 'post') return isset($_POST[$key]);
        return false;
    }
}
