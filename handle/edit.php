<?php
require_once '../inc/connection.php';
require_once '../App.php';

use Classes\Session;
use Classes\Request;

// Check if the form was submitted via POST and an ID is present in the GET request
if ($request->check('post', 'submit') && $request->check("get", "id")) {

    // Retrieve and filter input values
    $id = $request->get("id");
    $title = $request->filter($request->post('title'));

    // Validate the title (must be required and a string)
    $validation->validate("title", $title, ["required", "str"]);
    $errors = $validation->getError();

    // If validation errors exist, store them in the session and redirect back to the edit page
    if (!empty($errors)) {
        Session::set("errors", $errors);
        Request::redirect("../edit.php?id=$id");
    } else {
        // Check if a task with this ID exists
        $stmt = $conn->prepare("SELECT id FROM tasks WHERE id = ?");
        $stmt->execute([$id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row) {
            // Task exists, proceed to update
            $stmt = $conn->prepare("UPDATE tasks SET title = ? WHERE id = ?");
            $out = $stmt->execute([$title, $id]);

            if ($out) {
                // Update successful, set success message and redirect to index
                Session::set("success", ["Updated successfully."]);
                Request::redirect("../index.php");
            } else {
                // Update failed, set error message and redirect back to edit page
                Session::set("errors", ["Error while updating."]);
                Request::redirect("../edit.php?id=$id");
            }
        } else {
            // Task with the given ID does not exist, redirect to 404 page
            Request::redirect("../404.php");
        }
    }
}
