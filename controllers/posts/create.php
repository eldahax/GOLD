<?php

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../../design/create.css">
    <script src="../../js/create.js" defer></script>
</head>
<body>
    

<div class="container">
   

    <div class="holder">
         <div class="button">
<a href="../../pages/dashboard.php">        <button class="back">GO BACK</button></a>

    </div>
        <form action="validatePost.php" method="POST" novalidate enctype="multipart/form-data">
            <h2>ADD A PRODUCT</h2>
      <input type="text"name='title' id="title" placeholder="title" required aria-live="polite">
      <span class="titleError"></span>

      <input type="text" name="description" id="description" placeholder="description" required  aria-live="polite">
      <span class="descriptionError"></span>

      <input type="text" name="price" id="price" placeholder="price" required  aria-live="polite">
      <span class="priceError"></span>

      <input type="file" name="img" id="image" placeholder="choose a image" required  aria-live="polite">
     <span class="imageError"></span>

     <input type="submit" name="submit"  class="submit" value="SUBMIT">

        </form>
    </div>
</div>
</body>
</html>