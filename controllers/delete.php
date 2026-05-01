<?php

include_once 'dbConn.php';
include_once 'crud.php';

$c = new crud();

if(isset($_POST['id'])){
    $id = $_POST['id'];

    if($c->deleteUser($id)){
        header('Location: ../pages/dashboard.php?msg=deleted');
    } else {
        header('Location: ../pages/dashboard.php?msg=error');
    }
    exit();
}

header("Location: ../pages/dashboard.php");
exit();


?>