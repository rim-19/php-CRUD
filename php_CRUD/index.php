<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>php CRUD</title>


  <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>

 
  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.3/umd/popper.min.js"></script>

  
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/css/bootstrap.min.css">

  <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/js/bootstrap.min.js"></script>
</head>
<body>
<?php require_once 'process.php' ; ?>



<?php if (isset($_SESSION['message'])): ?>
    <div class="alert alert-<?php echo $_SESSION['msg_type']; ?>">
        <?php
            echo $_SESSION['message'];
            unset($_SESSION['message']); 
            unset($_SESSION['msg_type']); 
        ?>
    </div>
<?php endif; ?>






<div class="container">
<?php
$sql = new mysqli('localhost', 'root', '', 'crud') or die(mysqli_error($sql)) ;
$result = $sql->query("SELECT * FROM data") or die($sql->error)
?>

<div class="div justify-content-center">
        <h4 class="text-center">The records</h4>
        <table class="table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Location</th>
                    <th colspan="2">Action</th>
                </tr>
            </thead>


            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['name']; ?></td>
                    <td><?php echo $row['location']; ?></td>
                    <td>
                        <a href="?edit=<?php echo $row['id']; ?>" class="btn btn-info" style="color: whitesmoke;">Edit</a> | 
                        <a href="process.php?delete=<?php echo $row['id']; ?>" class="btn btn-danger">Delete</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </table>
    </div>



   <div class="row justify-content-center">
<form action="process.php" method="POST">
  <input type="hidden" name="id" value="<?php echo $id;?>">
    <div class="form-group">
    <label for="name"> your name : </label>
    <input type="text" name="name" value="<?php echo $name;?>" class=form-control placeholder="enter your name">
    </div>
    <div class="form-group">
    <label for="location"> your name : </label>
    <input type="text" name="location" value="<?php echo $location;?>" class="form-control" placeholder="enter your location">
    </div>
    <div class="form-group">
      <?php 
        if($update==true):
      ?>
      <button type="submit" name="update" class="btn btn-info">update</button>
      <?php 
       else:
      ?>
    <button type="submit" name="save" class="btn btn-primary">save</button>
    <?php 
       endif;
      ?>
    </div>
</form>
    </div>
</div>

</body>
</html>
