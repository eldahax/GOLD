<?php
session_start();
include_once('../controllers/dbConn.php');
include_once('../controllers/posts/productCrud.php');
$c = new productCrud();
$posts = $c->read();
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../design/navAndFooter.css">
    <link rel="stylesheet" href="../design/shop.css">
    <script src="../js/burgerMenu.js" defer></script>
    <script src="../js/functions.js" defer></script>
</head>

<body>
    <?php include_once('navbar.php'); ?>


    <main>
        <section class="shopWelcome">
            <div class="img a">
                <img src="https://i.pinimg.com/736x/57/b3/56/57b3563764a0825156d2c77cd34e4dce.jpg" alt="">
            </div>
            <div class="img t">
                <img src="https://i.pinimg.com/1200x/11/20/0f/11200f6eb7b3648eb08ec35cfd62962d.jpg" alt="">
                <p class="title">SHOP SECTION</p>
            </div>
            <div class="img">
                <img src="https://i.pinimg.com/736x/cc/f6/24/ccf6247abc387e62e0ee4f7a5702a0eb.jpg" alt="">
            </div>
        </section>


        <div class="searchElements">

            <!-- Categories -->
            <div class="categories">
                <button class="catBtn" data-category="ring">Rings</button>
                <button class="catBtn" data-category="necklace">Necklaces</button>
                <button class="catBtn" data-category="bracelet">Bracelets</button>
                <button class="catBtn" data-category="earring">Earrings</button>


                
             

            </div>
            

            <!-- Filters -->
            <div class="filters">
                <select class="filterSelect" id="priceFilter">
                    <option value="">Filter by price</option>
                    <option value="0-100">$0 — $100</option>
                    <option value="100-250">$100 — $250</option>
                    <option value="250-400">$250 — $400</option>
                </select>

                <select class="filterSelect" id="sortFilter">
                    <option value="">Sort by</option>
                    <option value="low-high">Price: Low → High</option>
                    <option value="high-low">Price: High → Low</option>
                    <option value="newest">Newest</option>
                </select>
            </div>


        </div>

        <div class="shopItems">
            <?php foreach ($posts as $p): ?>
                <div class="container">
                    <div class="g">
                        <img src="../controllers/posts/im/<?= $p['image_url'] ?>" alt="">
                        <p class="heart">♡</p>
                    </div>

                    <div class="text">
                        <p class="description"><?= $p['title'] ?></p>
                        <p class="price"><?= $p['price'] ?>$</p>
                    </div>
                </div>
            <?php endforeach; ?>

            <div class="container">
                <div class="g">
                    <img src="https://i.pinimg.com/1200x/6e/88/dd/6e88dd96fc46f5cfb25e0503c7449249.jpg" alt="">
                    <p class="heart">♡</p>
                </div>

                <div class="text">
                    <p class="description">Timeless gold ring designed for everyday elegance.</p>
                    <p class="price">135 $</p>
                </div>
            </div>

            <div class="container">
                <div class="g">
                    <img src="https://i.pinimg.com/1200x/0c/d2/ca/0cd2ca4ee05737970151493761994247.jpg" alt="">
                    <p class="heart">♡</p>
                </div>
                <div class="text">
                    <p class="description">Lightweight luxury made for layering or wearing solo.</p>
                    <p class="price">165 $</p>
                </div>
            </div>


            <div class="container">
                <div class="g">
                    <img src="https://i.pinimg.com/1200x/d2/c6/91/d2c691344c7687c4da32377593a9f7dc.jpg" alt="">
                    <p class="heart">♡</p>
                </div>
                <div class="text">
                    <p class="description">Elegant shine that frames your look beautifully.</p>
                    <p class="price">89 $</p>
                </div>
            </div>

            <div class="container">
                <div class="g">
                    <img src="https://i.pinimg.com/1200x/fa/ea/4e/faea4e4461096d42d65eae7acf100239.jpg" alt="">
                    <p class="heart">♡</p>
                </div>
                <div class="text">
                    <p class="description">A bold gold masterpiece crafted to command attention.</p>
                    <p class="price">165 $</p>
                </div>
            </div>


            <div class="container">
                <div class="g">
                    <img src="https://i.pinimg.com/1200x/b0/52/2d/b0522d1d8cd26f44c09d3c7e5cad2f38.jpg" alt="">
                    <p class="heart">♡</p>
                </div>
                <div class="text">
                    <p class="description">Elegant shine that frames your look beautifully.</p>
                    <p class="price">89 $</p>
                </div>
            </div>

            <div class="container">
                <div class="g">
                    <img src="https://i.pinimg.com/1200x/86/dd/44/86dd44912fa001ea91567c5383b0c5e0.jpg" alt="">
                    <p class="heart">♡</p>
                </div>
                <div class="text">
                    <p class="description">A bold gold masterpiece crafted to command attention.</p>
                    <p class="price">165 $</p>
                </div>
            </div>



            <div class="container">
                <div class="g">
                    <img src="https://i.pinimg.com/1200x/64/fe/be/64febef4424ab73cbe2d5132457bc7a0.jpg" alt="">
                    <p class="heart">♡</p>
                </div>
                <div class="text">
                    <p class="description">Elegant shine that frames your look beautifully.</p>
                    <p class="price">89 $</p>
                </div>
            </div>

            <div class="container">
                <div class="g">
                    <img src="https://i.pinimg.com/1200x/89/07/d0/8907d091cc84473856d68ae67e9d3e60.jpg" alt="">
                    <p class="heart">♡</p>
                </div>
                <div class="text">
                    <p class="description">A bold gold masterpiece crafted to command attention.</p>
                    <p class="price">165 $</p>
                </div>
            </div>




            <div class="container">
                <div class="g">
                    <img src="https://i.pinimg.com/1200x/15/7a/f0/157af086518698f4301668aa5f65bf7b.jpg" alt="">
                    <p class="heart">♡</p>
                </div>
                <div class="text">
                    <p class="description">A bold gold masterpiece crafted to command attention.</p>
                    <p class="price">165 $</p>
                </div>
            </div>




            <div class="container">
                <div class="g">
                    <img src="https://i.pinimg.com/1200x/41/bc/85/41bc8579016491dfd017a40a7a112ea3.jpg" alt="">
                    <p class="heart">♡</p>
                </div>
                <div class="text">
                    <p class="description">A bold gold masterpiece crafted to command attention.</p>
                    <p class="price">165 $</p>
                </div>
            </div>



            <div class="container">
                <div class="g">
                    <img src="https://i.pinimg.com/736x/07/2a/79/072a793e3a5401d65430804ce5c48339.jpg" alt="">
                    <p class="heart">♡</p>
                </div>
                <div class="text">
                    <p class="description">A bold gold masterpiece crafted to command attention.</p>
                    <p class="price">165 $</p>
                </div>
            </div>



            <div class="container">
                <div class="g">
                    <img src="https://i.pinimg.com/736x/14/33/ff/1433ff15c6d075dd945d16212fbd65c4.jpg" alt="">
                    <p class="heart">♡</p>
                </div>
                <div class="text">
                    <p class="description">A bold gold masterpiece crafted to command attention.</p>
                    <p class="price">165 $</p>
                </div>
            </div>



            <div class="container">
                <div class="g">
                    <img src="https://i.pinimg.com/1200x/fe/fb/43/fefb430b69f173512a67190ea5890c41.jpg" alt="">
                    <p class="heart">♡</p>
                </div>
                <div class="text">
                    <p class="description">A bold gold masterpiece crafted to command attention.</p>
                    <p class="price">165 $</p>
                </div>
            </div>
        </div>
    </main>
</body>

</html>