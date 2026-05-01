<?php

include_once 'crud.php';
if($_SERVER['REQUEST_METHOD']=='POST' && isset($_POST['submit'])){

$username=$_POST['username'];
$password=$_POST['password'];

$c=new crud();
$exist=$c->getUserEmail($username);

session_start();
if($exist && password_verify($password,$exist['password'])){
   $_SESSION['role']=$exist['role'];
   $_SESSION['email']=$exist['email'];
   $_SESSION['name']=$exist['name'];
   $_SESSION['id']=$exist['id'];
   
   if($_SESSION['role']=='admin'){
    header('Location: ../pages/dashboard.php');
    exit();
   }
   else{
    header('Location: ../pages/home.php');
    exit();
   }
}
else{
    $_SESSION['loginError']='Wrong credentials';
    header('Location: ../pages/login.php');
}


}
?>