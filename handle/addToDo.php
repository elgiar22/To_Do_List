<?php
require_once '../inc/connection.php';
require_once '../App.php';

use Classes\Session;
use Classes\Request;

if ($request->check('post', 'submit')) {
    $title = $request->filter($request->post('title'));

    //validation
    
   $validation->validate("title" , $title , ["required" , "str"]);
   $errors = $validation->getError();
    //errors session -> form
   if(!empty($errors)){
    Session::set("errors" , $errors);
    Request::redirect("../index.php");
}else{
    //insert
    $result = $conn->prepare("insert into tasks (`title`) values(:title)");
    $result->bindParam(":title",$title,PDO::PARAM_STR);
    $out = $result->execute();
    if($out){
        //session success -> index
        Session::set("success" , ["Title created."]);
        Request::redirect("../index.php");
    }else{
    Session::set("errors" , ["error while inserted"]);
    Request::redirect("../index.php");

    }
   }


}else{
    $request->redirect("../index.php");

}