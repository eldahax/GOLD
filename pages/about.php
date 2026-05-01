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
<link rel="stylesheet" href="../design/about.css">
   <link rel="stylesheet" href="../design/navAndFooter.css">
   <script src="../js/burgerMenu.js" defer></script>
   
   
  
</head>



  <?php
include_once ('navbar.php');
?>
<main>
  
<section class="aboutHero">

<div class="text">
  <h2>ABOUT KOLICA GOLD</h2>

  <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Consectetur voluptatum beatae dolorum quod est, eligendi facilis eaque cum officia placeat voluptate possimus nesciunt repudiandae enim illo distinctio. Rem, sit rerum.</p>
  <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Delectus, enim eum nostrum repudiandae possimus dolores totam, libero, id repellendus ipsum doloremque iure dignissimos assumenda neque autem obcaecati numquam omnis laudantium.</p>
  <button class="findout">more</button>
</div>
</section>



<section class="achievements">
  <div class="achievements-container">
    
    <h2 class="section-title">Our Achievements</h2>

    <div class="stats-flex">
      
      <div class="stat-card">
        <h3 class="stat-number">12+</h3>
        <p class="stat-label">Years of Craftsmanship</p>
      </div>

      <div class="stat-card">
        <h3 class="stat-number">8,500+</h3>
        <p class="stat-label">Happy Clients</p>
      </div>

      <div class="stat-card">
        <h3 class="stat-number">15,000+</h3>
        <p class="stat-label">Jewelry Pieces Created</p>
      </div>

      <div class="stat-card">
        <h3 class="stat-number">4.9★</h3>
        <p class="stat-label">Average Customer Rating</p>
      </div>

    </div>

  </div>
</section>


<section class="team">

<div class="title">

<h1>MEET THE TEAM</h1>
</div>


<div class="cont">

  
<div class="teamC">
  <div class="img">
    <img src="https://i.pinimg.com/1200x/09/04/88/090488cd968fc9b2f36565c891ff3602.jpg" alt="">
  </div>
  <div class="text">
    <h3 class="name">Laureta Kolica</h3>
    <p class="p">Lorem ipsum dolor sit amet consectetur adipisicing elit. Aspernatur quod voluptatum velit iure cum officia!luptatibus</p>
  </div>
</div>


<div class="teamC">
  <div class="img">
    <img src="https://i.pinimg.com/736x/bd/3b/16/bd3b16868f55313d5d70415d8b969a91.jpg" alt="">
  </div>
  <div class="text">
    <h3 class="name">Laureta Kolica</h3>
    <p class="p">Lorem ipsum dolor sit amet consectetur adipisicing elit. Aspernatur quod voluptatum velit iure cum officia!luptatibus</p>
  </div>
</div>



<div class="teamC">
  <div class="img">
    <img src="https://i.pinimg.com/1200x/99/3a/f7/993af7472692ffc6c9d93aead6c10b48.jpg" alt="">
  </div>
  <div class="text">
    <h3 class="name">Laureta Kolica</h3>
    <p class="p">Lorem ipsum dolor sit amet consectetur adipisicing elit. Aspernatur quod voluptatum velit iure cum officia!luptatibus</p>
  </div>
</div>



</section>


<section class="reviews">


<div class="revContainer">
  <div class="textR">
    <h2>WHAT OUR COSTUMERS SAY?</h2>
  </div>

  <div class="revHolder">
    <div class="imgR">
      <img src="" alt="" class="revImg">
    </div>
    <div class="review">
      <img class="rr" src="" alt="">
      <h3 class="revName"></h3>
      <p class="revText"></p>

    </div>
  </div>
</div>
</section>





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


<script>
const reviews = [
  {
    mainImg: "https://i.pinimg.com/1200x/c8/91/28/c89128945cd825879315edd0ac18e2fa.jpg",
    avatar: "https://i.pinimg.com/736x/5a/61/ac/5a61ac478b8462bcaa3156e1b5312982.jpg",
    name: "Linazz",
    text: "Absolutely stunning craftsmanship. The details are unreal."
  },
  {
    mainImg: "https://i.pinimg.com/1200x/4a/3f/6c/4a3f6cba3a391fcc629f05ecd786a786.jpg",
    avatar: "https://i.pinimg.com/1200x/87/8c/df/878cdf76bf128afc7e2b882072326229.jpg",
    name: "Arta K.",
    text: "Elegant, classy, and worth every cent. My favorite jewelry brand."
  },
  {
    mainImg: "https://i.pinimg.com/736x/a2/1f/86/a21f868e508e26f0629f5c0b88d7c11d.jpg",
    avatar: "https://i.pinimg.com/736x/8e/87/06/8e870613d27a27c5deba192b92d33d81.jpg",
    name: "Elira M.",
    text: "Luxury feel, fast delivery, beautiful packaging. 10/10."
  }
];

const mainImg = document.querySelector('.revImg');
const avatar = document.querySelector('.rr');
const nameEl = document.querySelector('.revName');
const textEl = document.querySelector('.revText');

let index = 0;

function changeReview(){
  index = (index + 1) % reviews.length;
  const r = reviews[index];

  mainImg.src = r.mainImg;
  avatar.src = r.avatar;
  nameEl.textContent = r.name;
  textEl.textContent = r.text;
}

setInterval(changeReview, 4000);
</script>