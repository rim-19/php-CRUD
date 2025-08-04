<?php

session_start();
$name='';
$location='';
$update=false;
$id=0;
$sql = new mysqli('localhost', 'root', '', 'crud') or die(mysqli_error($sql)) ; 
if (isset($_POST['save'])) {
    $name = $_POST['name'];
    $location = $_POST['location'];

 $sql->query("INSERT INTO data (name, location) VALUES('$name', '$location')") or
        die(mysqli_error($sql));

        $_SESSION['message']= "record has been saved!";
    $_SESSION['msg_type']='success';
    header("Location: index.php");
}

 if (isset($_GET['delete'])) {
 
    $id = $_GET['delete'];
    

    
    $sql->query("DELETE FROM data WHERE id=$id") or
        die(mysqli_error($sql));
        $_SESSION['message']= "record has been deleted!";
    $_SESSION['msg_type']='danger';
    header("Location: index.php");
    } 

    if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $update=true;

    
    $result = $sql->query("SELECT * FROM data WHERE id=$id") or die(mysqli_error($sql));

   
    if (count(array($result)) == 1) {
        $row = $result->fetch_array();
        $name = $row['name'];
        $location = $row['location'];
    }
}


if (isset($_POST['update'])) {
    $id = $_POST['id']; 
    $name = $_POST['name'];
    $location = $_POST['location'];

    $sql->query("UPDATE data SET name='$name', location='$location' WHERE id=$id") or
        die(mysqli_error($sql));

    $_SESSION['message'] = "Record has been updated!";
    $_SESSION['msg_type'] = "warning"; 

    header('location: index.php');
    exit();
}
?>

