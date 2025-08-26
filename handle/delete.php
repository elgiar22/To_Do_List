<?php

require_once '../inc/connection.php';
require_once '../App.php';


if ($request->check('get', 'id')) {
    $id = $request->get("id");


        // Check if a task with this ID exists
        $stmt = $conn->prepare("SELECT id FROM tasks WHERE id = ?");
        $stmt->execute([$id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row) {
        $stmt = $conn->prepare("delete FROM tasks WHERE id = ?");
        $out = $stmt->execute([$id]);

        if($out){
            $session->set("success" , ["deleted successfuly"]);
            $request->redirect("../index.php");
        }else{
            $session->set("errors" , ["error while deleted"]);
            $request->redirect("../index.php");

        }
        
        }else{
        $request->redirect("../404.php");

        }




}else{
    $request->redirect("../index.php");
}