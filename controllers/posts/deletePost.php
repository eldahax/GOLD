<?php
include_once ('productCrud.php');


if(isset($_POST['delete'])){
    $id=$_POST['id'];
    $x=new productCrud();
    $x->delete($id);
    header('Location: ../../pages/dashboard.php');
    exit();
}
else{
  
}

?>