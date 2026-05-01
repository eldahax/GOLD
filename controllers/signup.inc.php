<?php
include_once 'dbConn.php';
include_once 'crud.php';
$c=new crud();

if($_SERVER['REQUEST_METHOD']=='POST' && isset($_POST['submit'])){
    $name=$_POST['name']??'';
    $username=$_POST['username']??'';
    $password=$_POST['password']??'';
    
    $exist=$c->getUserEmail($username);

    session_start();

    if($exist){
        $_SESSION['signupError']='this user already exists';
        header('Location: ../pages/signup.php');
        exit();

    }
    else{
        $hashed=password_hash($password,PASSWORD_DEFAULT);
        $c->createUser($name,$username,$hashed);
        header("Location: ../login.php");
        exit();
    }

    
}
?>