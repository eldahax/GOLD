<?php

include_once 'productCrud.php';
$p=new productCrud();
$id=$_GET['id'];

$product=$p->getProduct($id);

if($_SERVER['REQUEST_METHOD']=='POST'&& isset($_POST['update'])){
    $title=$_POST['title'];
    $description=$_POST['description'];
    $price=$_POST['price'];
    $p->updatePost($title,$description,$price,$id);
    header('Location: ../../pages/dashboard.php');
    exit();
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../../design/create.css">
    <script src="../../js/update.js" defer></script>
</head>
<body>
    

<div class="container">
   

    <div class="holder">
         <div class="button">
<a href="../../pages/dashboard.php">        <button class="back">GO BACK</button></a>

    </div>
        <form action="" method="POST" novalidate enctype="multipart/form-data">
            <h2>UPDATE PRODUCT</h2>
      <input type="text"name='title' id="title" placeholder="title" required aria-live="polite" value="<?= $product['title'] ?>">
      <span class="titleError"></span>

      <input type="text" name="description" id="description" placeholder="description" required  aria-live="polite" value="<?= $product['description'] ?>">
      <span class="descriptionError"></span>

      <input type="text" name="price" id="price" placeholder="price" required  aria-live="polite" value="<?= $product['price'] ?>">
      <span class="priceError"></span>

     <input type="submit" name="update"  class="submit" value="UPDATE">

        </form>
    </div>
</div>
</body>
</html>
