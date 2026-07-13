<?php
include 'db.php';
?>

<?php
// Start session for cart
session_start();

// Initialize cart if not set
if(!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Example: Add to cart logic (if clicked)
if(isset($_GET['add_to_cart'])) {
    $product_id = $_GET['add_to_cart'];
    if(isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id]++;
    } else {
        $_SESSION['cart'][$product_id] = 1;
    }
    header("Location: index.php"); // reload page after adding
    exit();
}

// Function to count total items in cart
function cart_count() {
    return array_sum($_SESSION['cart']);
}
?>

<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Home Decor Website</title>
        <link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css" />
      

        <link rel="stylesheet" href="style.css?v=2">
  <!-------------------------Font Awesome Icons --------------->  
        <script src="https://kit.fontawesome.com/dad03e859c.js" crossorigin="anonymous"></script>

  <!----------x---------------Google font --------x------->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Alkatra&family=Berkshire+Swash&family=Comic+Neue:wght@700&family=Gentium+Book+Plus:wght@400;700&family=Lato:ital,wght@0,400;0,700;0,900;1,700&family=Lexend+Deca:wght@500&family=Lexend:wght@500&family=Montserrat:wght@500&family=Open+Sans:wght@500;800&family=Roboto:wght@100;400&family=Sue+Ellen+Francisco&family=Work+Sans:wght@400;700;900&display=swap" rel="stylesheet">
      
        <link href="https://fonts.googleapis.com/css2?family=Spartan:wght@100;200;300;400;500;600;700;800;900;&display:swap">
 
    </head>

    <body>

 <section id="header">
            <a href="#"><img src="photo/new logo.png" class="nav-logo"></a>
            <div>
      <ul id="navbar">
 <li><a href="index.php" class="active">Home</a></li>
 <li><a href="index.php#space">Shop</a></li>
 <li><a href="index.php#banner">Offer</a></li>
 <li><a href="index.php#newsletter">Contact</a></li>
 <li><a href="cart.php" id="lg-bag"><i class="fal fa-shopping-bag"></i></a>
   <span class="quantity">0</span>
 </li>
 <li><a href="#" id="close"<i class="far fa-times"></i></a></li>
 <li><a href="login.php" id="loginBtn">Login</a></li>
 <li><a href="signup.php" id="signupBtn">Sign Up</a></li>
                </ul>
            </div>
<div id="mobile">
  <a href="cart.html" ><i class="fal fa-shopping-bag"></i>
    <span class="quantity">0</span>
  </a>
  <i id="bar" class="fas fa-outdent"></i>
</div>
</section>

<section id="hero">
  <h2>Grab your super deals</h2>
  <h1>In just one click !</h1>
  <p>Up to 40% off!</p>
  <button ><a href="index.php#space">Shop Now</a></button>
  
</section>

<section id="feature" class="section-p1">
  <div class="fe-box">
    <img src="photo/shipping.png" alt="">
    <h6>Free Shipping</h6>
  </div>
  
  <div class="fe-box">
    <img src="photo/online order.png" alt="">
    <h6>Online Order</h6>
  </div>
  
  <div class="fe-box">
    <img src="photo/save money.png" alt="">
    <h6>Save Money</h6>
  </div>
  
  <div class="fe-box">
    <img src="photo/promotion.png" alt="">
    <h6>Promotions</h6>
  </div>
  
  <div class="fe-box">
    <img src="photo/happy sell.png" alt="">
    <h6>Happy Sell</h6>
  </div>
  
  <div class="fe-box">
    <img src="photo/24 support.png" alt="">
    <h6>F24/7 Support</h6>
  </div>
  
</section>

<section id="product1" class="section-p1">
  <div id="space">
    
  </div>
  <h2>Featured Products</h2>
  <p>New Modern Design</p>
  <div class="pro-container">

     <div class="pro" onclick="window.location.href='product-details.php?id=1'">
      <img src="photo/id 1.png" alt="">
      <div class="des">
        <span>DecoCrafto</span>
        <h5>2D Fairy and Moon Acrylic Tabletop Decor</h5>
        <div class="star">
          <i class="fas fa-star"></i>
           <i class="fas fa-star"></i>
           <i class="fas fa-star"></i>
           <i class="fas fa-star"></i>
           <i class="fas fa-star"></i>
        </div>
        <h4>৳1,698</h4>
      </div>
      <a href=""><i class="fal fa-shopping-cart cart"></i></a>
    </div>
    
    
    <div class="pro" onclick="window.location.href='product-details.php?id=2'">
      <img src="photo/Decorative Marble and Stone Showpiece.png" alt="">
      <div class="des">
        <span>DecoCrafto</span>
        <h5>Decorative Marble and Stone Showpiece</h5>
        <div class="star">
          <i class="fas fa-star"></i>
           <i class="fas fa-star"></i>
           <i class="fas fa-star"></i>
           <i class="fas fa-star"></i>
           <i class="fas fa-star"></i>
        </div>
        <h4>৳1,500</h4>
      </div>
      <a href=""><i class="fal fa-shopping-cart cart"></i></a>
    </div>
    
    
    <div class="pro" onclick="window.location.href='product-details.php?id=3'">
      <img src="photo/Elegant Gold & Crystal Beaded Dome Table Lamp.png" alt="">
      <div class="des">
        <span>DecoCrafto</span>
        <h5>Elegant Gold & Crystal Beaded Dome Table Lamp</h5>
        <div class="star">
          <i class="fas fa-star"></i>
           <i class="fas fa-star"></i>
           <i class="fas fa-star"></i>
           <i class="fas fa-star"></i>
           <i class="fas fa-star"></i>
        </div>
        <h4>৳4,350</h4>
      </div>
      <a href=""><i class="fal fa-shopping-cart cart"></i></a>
    </div>
    
    
    <div class="pro" onclick="window.location.href='product-details.php?id=4'">
      <img src="photo/Exclusive Luxuries Showpiece for Home Décor – MS6103.png
      " alt="">
      <div class="des">
        <span>DecoCrafto</span>
        <h5>Exclusive Luxuries Showpiece for Home Décor – MS6103</h5>
        <div class="star">
          <i class="fas fa-star"></i>
           <i class="fas fa-star"></i>
           <i class="fas fa-star"></i>
           <i class="fas fa-star"></i>
           <i class="fas fa-star"></i>
        </div>
        <h4>৳499</h4>
      </div>
      <a href=""><i class="fal fa-shopping-cart cart"></i></a>
    </div>
    
    
    
    <div class="pro" onclick="window.location.href='product-details.php?id=5'">
      <img src="photo/Exclusive Luxuries Showpiece for Home Décor – SPML003A.png" alt="">
      <div class="des">
        <span>DecoCrafto</span>
        <h5>Exclusive Luxuries Showpiece for Home Décor – SPML003A</h5>
        <div class="star">
          <i class="fas fa-star"></i>
           <i class="fas fa-star"></i>
           <i class="fas fa-star"></i>
           <i class="fas fa-star"></i>
           <i class="fas fa-star"></i>
        </div>
        <h4>৳899</h4>
      </div>
      <a href=""><i class="fal fa-shopping-cart cart"></i></a>
    </div>
    
    
    
    <div class="pro" onclick="window.location.href='product-details.php?id=6'">
      <img src="photo/Exclusive Luxuries Table Clock for Home Décor – SPML013A.png" alt="">
      <div class="des">
        <span>DecoCrafto</span>
        <h5>Exclusive Luxuries Table Clock for Home Décor – SPML013A </h5>
        <div class="star">
          <i class="fas fa-star"></i>
           <i class="fas fa-star"></i>
           <i class="fas fa-star"></i>
           <i class="fas fa-star"></i>
           <i class="fas fa-star"></i>
        </div>
        <h4>৳1250</h4>
      </div>
      <a href=""><i class="fal fa-shopping-cart cart"></i></a>
    </div>
    
    
    
    <div class="pro" onclick="window.location.href='product-details.php?id=7'">
      <img src="photo/Wall showpiece.png" alt="">
      <div class="des">
        <span>DecoCrafto</span>
        <h5>Wall showpiece</h5>
        <div class="star">
          <i class="fas fa-star"></i>
           <i class="fas fa-star"></i>
           <i class="fas fa-star"></i>
           <i class="fas fa-star"></i>
           <i class="fas fa-star"></i>
        </div>
        <h4>৳600</h4>
      </div>
      <a href=""><i class="fal fa-shopping-cart cart"></i></a>
    </div>
    
    
    
    <div class="pro" onclick="window.location.href='product-details.php?id=8'">
      <img src="photo/Xtore Hand Crafted Swan Pair Home Decor Figurine.png" alt="">
      <div class="des">
        <span>DecoCrafto</span>
        <h5>Xtore Hand Crafted Swan Pair Home Decor Figurine</h5>
        <div class="star">
          <i class="fas fa-star"></i>
           <i class="fas fa-star"></i>
           <i class="fas fa-star"></i>
           <i class="fas fa-star"></i>
           <i class="fas fa-star"></i>
        </div>
        <h4>৳1999</h4>
      </div>
      <a href=""><i class="fal fa-shopping-cart cart"></i></a>
    </div>

    <div class="pro" onclick="window.location.href='product-details.php?id=9'">
      <img src="photo/id 9.png" alt="">
      <div class="des">
        <span>DecoCrafto</span>
        <h5>Wind Chime Door Bell</h5>
        <div class="star">
          <i class="fas fa-star"></i>
           <i class="fas fa-star"></i>
           <i class="fas fa-star"></i>
           <i class="fas fa-star"></i>
           <i class="fas fa-star"></i>
        </div>
        <h4>৳165</h4>
      </div>
      <a href=""><i class="fal fa-shopping-cart cart"></i></a>
    </div>


    <div class="pro" onclick="window.location.href='product-details.php?id=10'">
      <img src="photo/id 10.png" alt="">
      <div class="des">
        <span>DecoCrafto</span>
        <h5>Multicolour Hariken Candle </h5>
        <div class="star">
          <i class="fas fa-star"></i>
           <i class="fas fa-star"></i>
           <i class="fas fa-star"></i>
           <i class="fas fa-star"></i>
           <i class="fas fa-star"></i>
        </div>
        <h4>৳450</h4>
      </div>
      <a href=""><i class="fal fa-shopping-cart cart"></i></a>
    </div>

    <div class="pro" onclick="window.location.href='product-details.php?id=11'">
      <img src="photo/id 11.jpg" alt="">
      <div class="des">
        <span>DecoCrafto</span>
        <h5>Showpiece - SE CYCLE</h5>
        <div class="star">
          <i class="fas fa-star"></i>
           <i class="fas fa-star"></i>
           <i class="fas fa-star"></i>
           <i class="fas fa-star"></i>
           <i class="fas fa-star"></i>
        </div>
        <h4>৳199</h4>
      </div>
      <a href=""><i class="fal fa-shopping-cart cart"></i></a>
    </div>
    

    <div class="pro" onclick="window.location.href='product-details.php?id=12'">
      <img src="photo/Cute Couple Decorative Showpiece Lighting System Gift Item.png" alt="">
      <div class="des">
        <span>DecoCrafto</span>
        <h5>Cute Couple Decorative Showpiece Lighting System Gift Item</h5>
        <div class="star">
          <i class="fas fa-star"></i>
           <i class="fas fa-star"></i>
           <i class="fas fa-star"></i>
           <i class="fas fa-star"></i>
           <i class="fas fa-star"></i>
        </div>
        <h4>৳150</h4>
      </div>
      <a href=""><i class="fal fa-shopping-cart cart"></i></a>
    </div>
    

    

    
  </div>
</section>

<section id="banner" class="section-m1">
  <h4> Here You Are!</h4>
  <h2>Up to <span>40% off </span> - Exclusive Luxuries Flower Vase</h2>
  </section>

<section id="product1" class="section-p1">
  <h2>New Arrivals</h2>
  <p>New Modern Design</p>
  <div class="pro-container">

    <div class="pro"  onclick="window.location.href='product-details.php?id=15'">
      <img src="photo/Exclusive Luxuries Flower Vase for Home Décor3.png" alt="">
      <div class="des">
        <span>DecoCrafto</span>
        <h5>Exclusive Luxuries Flower Vase for Home Décor-012A</h5>
        <div class="star">
          <i class="fas fa-star"></i>
           <i class="fas fa-star"></i>
           <i class="fas fa-star"></i>
           <i class="fas fa-star"></i>
           <i class="fas fa-star"></i>
        </div>
        <h4>৳2,050</h4>
      </div>
      <a href=""><i class="fal fa-shopping-cart cart"></i></a>
    </div>
    
    
    <div class="pro"  onclick="window.location.href='product-details.php?id=16'">
      <img src="photo/Exclusive Luxuries Flower Vase for Home Décor2.png" alt="">
      <div class="des">
        <span>DecoCrafto</span>
        <h5>Exclusive Luxuries Flower Vase for Home Décor-013A</h5>
        <div class="star">
          <i class="fas fa-star"></i>
           <i class="fas fa-star"></i>
           <i class="fas fa-star"></i>
           <i class="fas fa-star"></i>
           <i class="fas fa-star"></i>
        </div>
        <h4>৳2,499</h4>
      </div>
      <a href=""><i class="fal fa-shopping-cart cart"></i></a>
    </div>
    
    
    <div class="pro"  onclick="window.location.href='product-details.php?id=17'">
      <img src="photo/Exclusive Luxuries Flower Vase for Home Décor.png" alt="">
      <div class="des">
        <span>DecoCrafto</span>
        <h5>Exclusive Luxuries Flower Vase for Home Décor-014A</h5>
        <div class="star">
          <i class="fas fa-star"></i>
           <i class="fas fa-star"></i>
           <i class="fas fa-star"></i>
           <i class="fas fa-star"></i>
           <i class="fas fa-star"></i>
        </div>
        <h4>৳1,500</h4>
      </div>
      <a href=""><i class="fal fa-shopping-cart cart"></i></a>
    </div>
    
    
    <div class="pro"  onclick="window.location.href='product-details.php?id=18'">
      <img src="photo/Exclusive Luxuries Flower Vase for Home Décor – SPML015A.png" alt="">
      <div class="des">
        <span>DecoCrafto</span>
        <h5>Exclusive Luxuries Flower Vase for Home Décor – SPML015A</h5>
        <div class="star">
          <i class="fas fa-star"></i>
           <i class="fas fa-star"></i>
           <i class="fas fa-star"></i>
           <i class="fas fa-star"></i>
           <i class="fas fa-star"></i>
        </div>
        <h4>৳2,100</h4>
      </div>
      <a href=""><i class="fal fa-shopping-cart cart"></i></a>
    </div>
    
    
    
    <div class="pro"  onclick="window.location.href='product-details.php?id=19'">
      <img src="photo/Exclusive Luxuries Flower Vase for Home Décor – SPML011A.png" alt="">
      <div class="des">
        <span>DecoCrafto</span>
        <h5>Exclusive Luxuries Flower Vase for Home Décor – SPML011A</h5>
        <div class="star">
          <i class="fas fa-star"></i>
           <i class="fas fa-star"></i>
           <i class="fas fa-star"></i>
           <i class="fas fa-star"></i>
           <i class="fas fa-star"></i>
        </div>
        <h4>৳1,700</h4>
      </div>
      <a href=""><i class="fal fa-shopping-cart cart"></i></a>
    </div>
    
    
    
    <div class="pro"  onclick="window.location.href='product-details.php?id=20'">
      <img src="photo/Exclusive Luxuries Flower Vase for Home Décor – SPML008A.png" alt="">
      <div class="des">
        <span>DecoCrafto</span>
        <h5>Exclusive Luxuries Flower Vase for Home Décor – SPML008A</h5>
        <div class="star">
          <i class="fas fa-star"></i>
           <i class="fas fa-star"></i>
           <i class="fas fa-star"></i>
           <i class="fas fa-star"></i>
           <i class="fas fa-star"></i>
        </div>
        <h4>৳1,600</h4>
      </div>
      <a href=""><i class="fal fa-shopping-cart cart"></i></a>
    </div>
    
    
    
    <div class="pro"  onclick="window.location.href='product-details.php?id=21'">
      <img src="photo/Exclusive Luxuries Flower Vase for Home Décor – SPML007A.png" alt="">
      <div class="des">
        <span>DecoCrafto</span>
        <h5>Exclusive Luxuries Flower Vase for Home Décor – SPML007A</h5>
        <div class="star">
          <i class="fas fa-star"></i>
           <i class="fas fa-star"></i>
           <i class="fas fa-star"></i>
           <i class="fas fa-star"></i>
           <i class="fas fa-star"></i>
        </div>
        <h4>৳900</h4>
      </div>
      <a href=""><i class="fal fa-shopping-cart cart"></i></a>
    </div>
    
    
    
    <div class="pro"  onclick="window.location.href='product-details.php?id=22'">
      <img src="photo/Exclusive Luxuries Flower Vase for Home Décor – SPML004A.png" alt="">
      <div class="des">
        <span>DecoCrafto</span>
        <h5>Exclusive Luxuries Flower Vase for Home Décor - SPML004A</h5>
        <div class="star">
          <i class="fas fa-star"></i>
           <i class="fas fa-star"></i>
           <i class="fas fa-star"></i>
           <i class="fas fa-star"></i>
           <i class="fas fa-star"></i>
        </div>
        <h4>৳2,550</h4>
      </div>
      <a href=""><i class="fal fa-shopping-cart cart"></i></a>
    </div>
    
  </div>
</section>



<section id="newsletter" class="section-p1">
  <div class="newstext">
    <h4>Sign Up for Newsletters</h4>
    <p>Get Email updates about our latest shop and <span> special offers.</span> </p>
  </div>
    <div class="form">
    <input type="text" placeholder="Your email address">
       <button class="btn normal"><a href="signup.php">Sign Up</a></button>
    </div>
   
  </div>
  
</section>

<footer class="section-p1">
  
<div class="col">
<a href="#"><img class="logo" src="photo/new logo.png"></a>
    <h4>Contact</h4>
    <p><strong>Address:<strong>Rajshahi, Bangladesh</p>
    <p><strong>Phone:<strong>+88012345678, +88022334455</p>
    <p><strong>Hours:<strong>10.00 - 18.00, Mon - Sat</p>
       <div class="follow">
         <h4>Follow Us</h4>
         <div class="icon">
           <i class="fab fa-facebook-f"></i>
           <i class="fab fa-instagram"></i>
           <i class="fab fa-twitter"></i>
           <i class="fab fa-youtube"></i>
            </div>
       </div>
       </div>
      
    
 </footer>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" integrity="sha512-1ycn6IcaQQ40/MKBW2W4Rhis/DbILU74C1vSrLJxCq57o941Ym01SwNsOMqvEBFlcgUa6xLiPY/NS5R+E6ztJQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
   

<script src="script.js"></script>
    </body>

</html>