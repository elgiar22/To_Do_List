<?php
require_once 'inc/header.php';
?>
<?php
use Classes\Session;
?>

  <body style="background-color:rgb(66, 65, 65); color: white;">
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
  <div class="container my-5">

    <!-- Add To-Do Form -->
    <div class="row justify-content-center">
      <div class="col-md-6">
        <form action="handle/addToDo.php" method="post">
          <textarea class="form-control" rows="3" placeholder="Enter your note here" name="title" ></textarea>
          <button type="submit" class="btn btn-info text-white mt-3 w-100" name="submit">Add To Do</button>
        </form>
      </div>
    </div>

    <!-- Notes Sections -->
    <div class="row mt-5 justify-content-between">
      
      <!-- All Notes -->
      <div class="col-md-3">
        <h4>All Notes</h4>
        <div class="mt-3">

        <?php
        $result = $conn->query("select * from tasks where status='all' order by id desc");
        $allNotes = $result->fetchAll(PDO::FETCH_ASSOC);

        if($allNotes){
          foreach($allNotes as $all):
          ?>
          <div class="alert alert-info p-3">
            <h5><?php echo $all['title'] ?></h5>
            <small class="text-light"><?php echo $all['create_at'] ?></small>
            <div class="d-flex justify-content-between mt-3">
              <a href="edit.php?id=<?php echo $all['id'] ?>" class="btn btn-sm btn-info text-white"><i class="fas fa-edit me-1"></i>Edit</a>
              <a href="handle/goto.php?status=doing&id=<?php echo $all['id'] ?>" class="btn btn-sm btn-info text-white"><i class="fas fa-play me-1"></i>Doing</a>
            </div>
          </div>
          <?php
          endforeach;
        }else{
          ?>
          <!-- Empty State -->
          <div class="alert alert-info text-center">No notes found</div>
            <?php
        }
        ?>


        
          <!-- Sample Note -->

        </div>
      </div>


      <!-- Doing -->
      <div class="col-md-3">
        <h4>Doing</h4>
        <div class="mt-3">
             <?php 
        $result = $conn->query("select * from tasks where status='doing' order by id desc");
        $doingNotes = $result->fetchAll(PDO::FETCH_ASSOC);

        if($doingNotes){
          
          foreach($doingNotes as $doing):
          ?>
            <div class="alert alert-success p-3">
            <h5><?php echo $doing['title'] ?></h5>
            <small class="text-light"><?php echo $doing['create_at'] ?></small>
            <div class="d-flex justify-content-end mt-3">
              <a href="handle/goto.php?status=done&id=<?php echo $doing['id'] ?>" class="btn btn-sm btn-success text-white"><i class="fas fa-check me-1"></i>Done</a>
            </div>
          </div>

        <?php
        endforeach;
      }else{
        ?>
          
          <div class="alert alert-success text-center">No tasks in progress</div>

        <?php 
        }
        ?>
     

        </div>
      </div>


      <!-- Done -->
      <div class="col-md-3">
        <h4>Done</h4>
        <div class="mt-3">
          <?php
         $result = $conn->query("select * from tasks where status='done' order by id desc");
        $doneNotes = $result->fetchAll(PDO::FETCH_ASSOC);

        if($doneNotes){
          foreach($doneNotes as $done):
          ?>
          <div class="alert alert-warning p-3 text-dark">
            <div class="d-flex justify-content-between">
              <small><?php echo $done['title'] ?></small>
              <a href="handle/delete.php?id=<?php echo $done['id'] ?>" onclick="return confirm('Are you sure you want to delete this note?')" class="text-danger">
                <i class="fas fa-times"></i>
              </a>
            </div>
            <small class="text-muted"><?php echo $done['create_at'] ?></small>
          </div>
          
          <?php
          endforeach;
        }else{
        ?>
          <div class="alert alert-warning text-center">No completed tasks</div>

          <?php
        }

          ?>


        </div>
      </div>

    </div>
  </div>

</body>
</html>
