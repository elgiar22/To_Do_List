<?php
require_once '../inc/connection.php';
require_once '../App.php';

use Classes\Session;
use Classes\Request;

// Check if 'status' and 'id' are present in the GET request
if ($request->check('get', 'status') && $request->check("get", "id")) {

    // Retrieve input values
    $id = $request->get("id");
    $status = $request->get("status");

    // Check if a task with this ID exists
    $stmt = $conn->prepare("SELECT id FROM tasks WHERE id = ?");
    $stmt->execute([$id]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($row) {
        // Task found, proceed to update the status
        $stmt = $conn->prepare("UPDATE tasks SET status = ? WHERE id = ?");
        $out = $stmt->execute([$status, $id]);

        if ($out) {
            // Update successful
            Session::set("success", ["Status updated successfully."]);
        } else {
            // Update failed
            Session::set("errors", ["Error while updating status."]);
        }

        // Redirect back to index page in both cases
        Request::redirect("../index.php");

    } else {
        // Task not found, redirect to 404
        Request::redirect("../404.php");
    }

} else {
    // Missing parameters, redirect to index
    Request::redirect("../index.php");
}
