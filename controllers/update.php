<?php
include_once 'dbConn.php';
include_once 'crud.php';
$cc=new crud();
$id=$_GET['id'];
$user=$cc->getUserById($id);

if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['update'])){
    $name=$_POST['name'];
    $email=$_POST['email'];

    $cc->updateUser($name,$email,$id);
    header('Location: ../pages/dashboard.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../../">
</head>
<body>
    
<form action="" method="POST">
<h3>UPDATE USER</h3>
<input type="text" name="name" value="<?= $user['name'] ?>">
<br>
<input type="email" name="email" value="<?= $user['email'] ?>">
<br>
<br>
<input type="submit" name='update' value='update'>
</form>
</body>
</html>