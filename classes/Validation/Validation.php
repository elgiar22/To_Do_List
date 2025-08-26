<?php

namespace Classes\Validation;

Class Validation {
    private $errors = [];

    public function validate($key , $value , $roles){  // ('title' , $title , [str requireed])
        foreach($roles as $role){
            $role = "Classes\Validation\\".$role;
            $object = new $role;

            $output = $object->check($key , $value);

            if($output != false){
                $this->errors[] = $output;
            }
        }
}

public function getError(){
    return $this->errors;
}


}