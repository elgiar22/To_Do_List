<?php

namespace Classes\Validation;

use Classes\Validation\Validator;

Class Str implements Validator{
    public function Check($key , $value){
        if(is_numeric($value)){
            return "$key must be string  ";
        }else{
            return null;
        }   
    }
}
