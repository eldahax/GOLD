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
  <title>Home</title>

  <link rel="stylesheet" href="../design/navAndFooter.css">
  <link rel="stylesheet" href="../design/home.css">
  <script src="../js/burgerMenu.js" defer></script>
</head>

<body>

<?php
include_once ('navbar.php');
?>
  <main>


    <section class="HomeWelcome">
      <div class="one">
        <?php
        if(isset($_SESSION['id']) && isset($_SESSION['name'])):?>
          <p class="name"> hey, <?= $_SESSION['name'] ?>!</p>
        
        <?php endif;?>
      </div>

      <div class="two">


        <div class="twoContainer">
          <h1>Timeless Elegance. Crafted in Gold.</h1>

         <p>Discover jewelry designed to celebrate love, milestones, and unforgettable moments. At Kolica Gold, every piece is crafted with precision, passion, and premium materials to bring brilliance into your everyday life.</p>
          <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Aliquam, blanditiis? Quis, minus? Esse nam voluptates ex. Corporis autem unde quos minus blanditiis! Eveniet facilis sunt et voluptas in, quidem voluptates.</p>
          <button class="shop">SHOP NOW</button>
        </div>
      </div>
    </section>


    <section class="mainProduct">

      <div class="holdProduct">
        <div class="one">


          <div class="oneP">

            <img src="https://i.pinimg.com/1200x/d9/5d/96/d95d962f66061e7591f7d49ba8c4c939.jpg" alt="">
            <img src="https://i.pinimg.com/1200x/c4/e1/17/c4e11786aa58542add7a3a692da9b1ad.jpg" alt="">
            <img src="https://i.pinimg.com/736x/a6/4a/68/a64a6833941cad6a1085add9a93d0a59.jpg" alt="">
            <img src="https://i.etsystatic.com/36278065/r/il/c9dd9d/7101448923/il_1588xN.7101448923_d3mb.jpg" alt="">
          </div>

        </div>

        <div class="two">

          <div class="twoT">
            <h1>FIND THE PERFECT RING FOR THE PERFECT SPOUSE</h1>

            <p>
              Explore four uniquely crafted designs, each created to capture a different love story. Whether you prefer timeless elegance, modern brilliance, vintage charm, or bold sophistication, you’ll find a ring that feels truly yours.
            </p>

            <h3>Why You’ll Love It</h3>
            <div class="features">
              <p>✔  Premium 18K Gold & Certified Materials</p>
              <p>✔  Handcrafted Precision</p>
              <p>✔  Designed for Lasting Brilliance</p>
              <p>✔  Unique & Timeless Designs</p>
            </div>

            <button class="shopBtn">Explore Collection</button>



          </div>
        </div>

      </div>

    </section>




    <section class="Collections">

      

    <div class="collectionHolder">
     <div class="bannerColl">
      <span class="h1">Explore Our Signature Collections</span>
      <span class="i">rings</span>
      <span class="i">necklace</span>
      <span class="i">braclet</span>
      <span class="i">earings</span>
      <span class="i">collection</span>

     </div>


<div class="holdColl">
  
  
    <article class="collective">
     <div class="img">
      <img src="https://i.pinimg.com/736x/3f/af/98/3faf981a5d68bd45967b191aaf057a89.jpg" alt="">
     </div>
     <div class="text"></div>
    </article>

    <article class="collective">
     <div class="img">
      <img src="https://i.pinimg.com/736x/57/3d/15/573d159884bc7ef7a00fc16bbff1b7b2.jpg" alt="">
     </div>
     <div class="text"></div>
    </article>


    <article class="collective">
     <div class="img">
      <img src="https://i.pinimg.com/736x/38/47/e5/3847e54208217955b237e2fbc87ac6e7.jpg" alt="">
     </div>
     <div class="text"></div>
    </article>


    <article class="collective">
     <div class="img">
      <img src="https://i.pinimg.com/736x/b0/ee/d8/b0eed89b9357046a51bbda6bcb3830a8.jpg" alt="">
     </div>
     <div class="text"></div>
    </article>




</div>
    
    </div>
    </section>

<section class="whyUs">
  <div class="holdUS">

    <h1>WHY CHOOSE US?</h1>

    <div class="holdus-cont">

      <div class="left"></div>

      <div class="right">
        <div class="content">
          <h2>Crafted With Passion</h2>
          <p>
            Every piece is designed with precision, care, and attention to detail.
            We combine timeless elegance with modern luxury.
          </p>

          <h2>Premium Materials</h2>
          <p>
            We use only high-quality gold, diamonds, and certified gemstones to
            ensure lasting beauty and brilliance.
          </p>

          <h2>Trusted Quality</h2>
          <p>
            Thousands of happy customers trust us for engagement rings,
            wedding bands, and signature collections.
          </p>

          <button>Discover More</button>
        </div>
      </div>

    </div>
  </div>
</section>




    <div class="txtSlid">
      <h1>Best Sellers</h1>
      <p>Our most loved pieces,chosen by our costumers!</p>
    </div>

    <section class="slider">

    <div class="holdSlider">

    <div class="containerC">

      <div class="imgC">
        <img src="https://i.pinimg.com/1200x/39/d0/6e/39d06e03a98b528d205367f85d27f4eb.jpg" alt="">
      </div>
      <div class="text">
      <p class="titlez">Gold Carterier Watch </p>
      <p class="price">Price:347$</p>
    
      </div>
    </div>
    


     <div class="containerC">

      <div class="imgC">
        <img src="https://i.pinimg.com/736x/1f/fc/54/1ffc548fb3de2676710ce7bd768a803e.jpg" alt="">
      </div>
      <div class="text">
      <p class="titlez">Gold oval shaped diamon ring </p>
      <p class="price">Price:5799$</p>
     
      </div>
    </div>
    


    <div class="containerC">

      <div class="imgC">
        <img src="https://i.pinimg.com/1200x/13/ad/03/13ad03351a0b93cb7b0dec2767f4635f.jpg" alt="">
      </div>
      <div class="text">
      <p class="titlez">Gold oval shaped diamon ring  </p>
      <p class="price">Price:34700$</p>
      
      </div>
    </div>
    

    <div class="containerC">

      <div class="imgC">
        <img src="https://i.pinimg.com/1200x/b2/cb/7f/b2cb7ffbf3095e90aade43bbcca44fe1.jpg" alt="">
      </div>
      <div class="text">
      <p class="titlez">Gold Clover earings </p>
      <p class="price">Price:347$</p>
      
      </div>
    </div>
    

    <div class="containerC">

      <div class="imgC">
        <img src="https://i.pinimg.com/736x/db/b1/0b/dbb10b1ccf666feea8ee95316eb7c670.jpg" alt="">
      </div>
      <div class="text">
      <p class="titlez">Gold Carterier Watch </p>
      <p class="price">Price:347$</p>
      
      </div>
    </div>
    
   


 
     <div class="containerC">

      <div class="imgC">
        <img src="https://i.pinimg.com/736x/91/20/a6/9120a65a9dd48ca7fadc6044e64c7388.jpg" alt="">
      </div>
      <div class="text">
      <p class="titlez">Gold Carterier Watch </p>
      <p class="price">Price:347$</p>
   
      </div>
    </div>
    


    <div class="containerC">

      <div class="imgC">
        <img src="https://i.pinimg.com/1200x/db/3f/71/db3f71527d5a3bd47b2fde2de4283caf.jpg" alt="">
      </div>
      <div class="text">
      <p class="titlez">Gold Carterier Watch </p>
      <p class="price">Price:347$</p>
     
      </div>
    </div>
    

     

    <div class="containerC">

      <div class="imgC">
        <img src="https://i.pinimg.com/736x/20/1d/d6/201dd607767269815b3dc6739587326c.jpg" alt="">
      </div>
      <div class="text">
      <p class="titlez">Gold Carterier Watch </p>
      <p class="price">Price:347$</p>
      
      </div>
    </div>
    

    <div class="containerC">

      <div class="imgC">
        <img src="https://i.pinimg.com/1200x/a1/a0/a2/a1a0a2d8984be2f9f4c1e3948fb278e3.jpg" alt="">
      </div>
      <div class="text">
      <p class="titlez">Gold Carterier Watch </p>
      <p class="price">Price:347$</p>
      
      </div>
    </div>
    


    </div>

    </section>


    <section class="news">


    <div class="newsHold">
      <h3>STAY UPDATED</h3>
      <p>Stay updated when we have sales,special offers,new collections, special pieces and much more</p>

      <div class="inp">
        <input type="text" placeholder="email@gmail.com">
        <button>SUBMIT</button>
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
</body>

</html>