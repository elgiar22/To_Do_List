<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Note</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-dark text-white">
<?php
require_once 'inc/header.php';
require_once 'App.php';
require_once 'inc/connection.php';


use Classes\Session;
use Classes\Request;
?>
     <?php

foreach(Session::flash("errors") as $e){

      ?>
      <div class="alert alert-danger"><?php echo $e ?></div>
  <?php
}
?>

      <?php

foreach(Session::flash("success") as $s){

      ?>
      <div class="alert alert-success"><?php echo $s ?></div>
  <?php
}
?>

<?php

// check , catch id
if($request->check("get","id")){
  $id = $request->get("id");


// select id && title
$stmt = $conn->prepare("SELECT * FROM tasks WHERE id = ?");
$stmt->execute([$id]);
$out = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$out){

  $request->redirect("404.php");
}

}else{
  $request->redirect("404.php");
}
?>

  <div class="container w-50 mt-5">
    <h3 class="text-center mb-4">Edit Note</h3>

    <form action="handle/edit.php?id=<?php echo $id ?>" method="post">
      <textarea class="form-control" name="title" rows="4" ><?php echo  $out['title']; ?></textarea>

      <div class="text-center">
        <button type="submit" class="btn btn-info text-white mt-3 w-100" name="submit">Update</button>
      </div>  
    </form>
  </div>
</body>
</html>
