<?php

namespace Classes\Validation;

use Classes\Validation\Validator;
Class Required implements Validator{
    public function Check($key , $value){
        if(empty($value)){
            return "$key is required ";  
        }else{
            return null;
        }
    }
}