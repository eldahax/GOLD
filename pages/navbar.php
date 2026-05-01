<?php



?>



  <header>
    <nav>
      <ul id="menu">
        <li class="l"> <a href="../pages/home.php">HOME</a></li>
        <li class="l"><a href="../pages/about.php">ABOUT </a></li>
        <li class="l"><a href="../pages/shop.php">SHOP</a></li>
        <li class="l"><a href="../pages/contact.php">CONTACT </a></li>
    



        <li class="l">
          <div class="ic hide">
            <img src="../images/icons8-person-100.png" alt="">
            <img src="../images/icons8-shopping-cart-50.png" alt="">
            <img src="../images/icons8-heart-50.png" alt="">
           <?php if(!isset($_SESSION['id'])): ?>
            <p class="li b"><a href="">LogIn</a></p>
           <?php endif; ?>

           <?php if(isset($_SESSION['id'])): ?>
            <p class="li b"><a href="">Logout</a></p>
           <?php endif; ?>
            
            
   <?php if($_SESSION['role']=='admin'):?>
        <p class="li b"><a href="../pages/dashboard.php">DASHBOARD</a></p>
         <?php endif;?>


          </div>
        </li>

      </ul>


      <h3>KOLICAGOLD</h3>





      <div class="ic ic-row" id="hide">
          <img src="../images/icons8-person-100.png" alt="">
            <img src="../images/icons8-shopping-cart-50.png" alt="">
            <img src="../images/icons8-heart-50.png" alt="">
             <?php if(!isset($_SESSION['id'])): ?>
            <p class="li b"><a href="login.php">LogIn</a></p>
           <?php endif; ?>

           <?php if(isset($_SESSION['id'])): ?>
            <p class="li b"><a href="../controllers/logout.php">Logout</a></p>
           <?php endif; ?>
            
            
   <?php if(isset($_SESSION['role']) && $_SESSION['role']=='admin'):?>
        <p class="lib"><a href="../pages/dashboard.php">DASHBOARD</a></p>
         <?php endif;?>

      </div>



      <div id="burger">☰</div>


    </nav>
  </header>