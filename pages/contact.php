<?php
session_start();
if(!isset($_SESSION['id'])){
    header('Location: login.php');
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>ELURA</title>

   <link rel="stylesheet" href="../design/contact.css">
   <link rel="stylesheet" href="../design/navAndFooter.css">
   <script src="../js/burgerMenu.js" defer></script>
   
   
  
</head>
  
<body>
  
<?php
include_once ('navbar.php');
?>

<main>
  <div class="container">
    <div class="left">
      <h2>
      CONTACT US THROUGHT THIS FORM AND WE'LL GET BACK AT YOU AS SOON AS WE CAN
      </h2>

      <div class="info">
        <p class="label">EMAIL</p>
        <p>kolicGold@gmail.com</p>

        <p class="label">PHONE</p>
        <p>049-248-144</p>

        <p class="label">ADDRESS</p>
        <p>Bill-Clinton Address<br />City, Prishtinë</p>

        <p class="label">SOCIAL'S</p>
        <div class="social">
          <p>kolicaGold-instagram</p>
          <p>kolicaGold-facebook</p>
          <p>kolicaGold-linkedin</p>
        </div>



      </div>

    </div>

    <div class="right">
      <form method="POST" action="../cruds/contact/createMessage.inc.php" novalidate>
        <input type="text" name="name" placeholder="NAME" required />
        <div id="nameError" aria-live="polite"></div>
        <input type="text" name="phone" placeholder="PHONE" />
        <div id="phoneError" aria-live="polite"></div>
        <input type="email" name="email" placeholder="EMAIL" required />
        <div id="emailError" aria-live="polite"></div>
        <textarea name="message" placeholder="MESSAGE" required></textarea>
        <div id="textError" aria-live="polite"></div>
        <button type="submit" name="message" class="submit">SUBMIT</button>
      </form>


    </div>
  </div>


  <div class="iframee">


  <div class="rr">
    <h3>FIND US HERE</h3>
    <p>Direct map instructions,Your welcome at any time to visit our shop physically</p>
    <p>WORKING HOURS 09:00 - 20:00</p>
  </div>
  <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d23474.73006122254!2d21.114156552157226!3d42.654123246185684!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x13549ef1e1ab385f%3A0x4eeba7cc13123d32!2sBill%20Klinton%20Bulvar%C4%B1%2C%20Prishtina%2010000!5e0!3m2!1sen!2s!4v1770334980323!5m2!1sen!2s" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
  </div>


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