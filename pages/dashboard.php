<?php
include_once '../controllers/dbConn.php';
include_once '../controllers/crud.php';
include_once '../controllers/posts/productCrud.php';

$cr=new productCrud ();
$cc=new crud();
session_start();

$users=$cc->readUsers();
$posts=$cr->read();



if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}


if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: home.php");
    exit();
}
?>






<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>ELURA</title>

   <link rel="stylesheet" href="../design/dashboard.css">
   <link rel="stylesheet" href="../design/navAndFooter.css">
   <script src="../js/burgerMenu.js" defer></script>
   
   
  
</head>

<?php
include_once ('navbar.php');
?>

  <main>

  <div class="title">
    <h2>USERS DASHBOARD</h2>
  </div>
  <table class="table">
    <thead>


     <tr>
     <td>ID</td>
     <td>NAME</td>
     <td>EMAIL</td>
     <td>ACTIONS</td>
     </tr>
    </thead>
    <tbody>

  <?php foreach($users as $u):?>
     <tr>
     <td><?= htmlspecialchars($u['id']) ?></td>
     <td><?= htmlspecialchars($u['name']) ?></td>
    <td><?= htmlspecialchars($u['email']) ?></td>
     <td class="acti">
   <a  class="update" href="../controllers/update.php?id=<?=$u['id'] ?>">UPDATE</a>
       <form action="../controllers/delete.php" method="POST" >
     <input  type="hidden" name='id' value="<?=$u['id']?>">
     <input class="del" type="submit" value='delete' onclick="return confirm('Delete this user?')">
   
       </form>

  
     </td>
     </tr>
    <?php endforeach;?>
    </tbody>
  </table>




  <br><br><br><br><br><br><br><br><br><br>
<table class="table" id="post">


<thead >

<tr>
  <td>ID</td>
  <td>TITTLE</td>
  <td>DESCRIPTION</td>
  <td>PRICE</td>
  <td class="a"><p>ACTIONS</p></td>
 
  
  <td> <a class="create" href="../controllers/posts/create.php">CREATE POST</a></td>

</tr>

</thead>
<tbody>
  <?php foreach($posts as $p):?>
    <tr>
    <td><?= $p['product_Id'] ?></td>
    <td><?= $p['title'] ?></td>
    <td><?= $p['description'] ?></td>
    <td><?= $p['price'] ?></td>

    <td class="acti">
      <a href="../controllers/posts/updatePost.php?id=<?= $p['product_Id'] ?>" class="update">UPDATE</a>
   <form action="../controllers/posts/deletePost.php?id=<?= $p['product_Id'] ?>" class="delete" method="POST">
   <input type="hidden" name='id' value="<?= $p['product_Id'] ?>">
   <input type="submit" class="del" name="delete" value='delete' onclick="return confirm('delete this post?')">
   </form>
  </td>
  
  
    </tr>
    <?php endforeach;?>
</tbody>
</table>


  
  </main>



 <footer class="footer">
    <div class="footer-container">

      <div class="footer-section">
        <h3 class="footer-logo">kolicaGold</h3>
        <p class="footer-desc">Where modern design meets timeless comfort.</p>

        <div class="footer-socials">
          <a href="#"><img src="../images/icons8-instagram-50.png"></a>
          <a href="#"><img src="../images/icons8-linkedin-50.png"></a>
          <a href="#"><img src="../images/icons8-facebook-50 (1).png"></a>
          <a href="#"><img src="../images/icons8-tiktok-50.png"></a>
        </div>
      </div>



      <div class="footer-section">
        <h4>Support</h4>
        <ul>
          <li><a href="#">FAQs</a></li>
          <li><a href="#">Shipping & Returns</a></li>
          <li><a href="#">Privacy Policy</a></li>
          <li><a href="#">Terms & Conditions</a></li>
        </ul>
      </div>


      <div class="footer-section">
        <h4>Stay Updated</h4>
        <p>Join our mailing list for décor tips & offers.</p>

        <p class="email">kolicaGold@support.com</p>
        <p class="email">kolicaGold@return.com</p>

      </div>

    </div>

    <div class="footer-bottom">
      <p>© 2026 KOLICA GOLD— All Rights Reserved.</p>
    </div>
  </footer>



</body>

</html>