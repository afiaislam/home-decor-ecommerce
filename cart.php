<?php
session_start();
include 'db.php'; // Database connection

// Insert cart items into database if user is logged in
if(isset($_SESSION['user_id']) && !empty($_SESSION['cart'])){
    $user_id = $_SESSION['user_id'];
    foreach($_SESSION['cart'] as $product_id => $qty){
        $sql = "INSERT INTO cart (user_id, product_id, quantity) VALUES ('$user_id', '$product_id', '$qty')
                ON DUPLICATE KEY UPDATE quantity=quantity+'$qty'";
        mysqli_query($conn, $sql);
    }
}

// Remove item from cart
if(isset($_GET['remove']) && isset($_SESSION['cart'][$_GET['remove']])) {
    unset($_SESSION['cart'][$_GET['remove']]);
    header("Location: cart.php");
    exit();
}

// Clear cart
if(isset($_GET['clear'])) {
    $_SESSION['cart'] = [];
    header("Location: cart.php");
    exit();
}

// Function to count total items in cart
function cart_count() {
    return isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0;
}

// Products array (same as product-details.php)
$products = [
    "1" => ["name"=>"2D Fairy and Moon Acrylic Tabletop Decor","price"=>"৳1,698","img"=>"photo/id 1.png"],
    "2" => ["name"=>"Decorative Marble and Stone Showpiece","price"=>"৳1,500","img"=>"photo/Decorative Marble and Stone Showpiece.png"],
    "3" => ["name"=>"Elegant Gold & Crystal Beaded Dome Table Lamp","price"=>"৳4,350","img"=>"photo/Elegant Gold & Crystal Beaded Dome Table Lamp.png"],
    "4" => ["name"=>"Exclusive Luxuries Showpiece for Home Décor – MS6103","price"=>"৳499","img"=>"photo/Exclusive Luxuries Showpiece for Home Décor – MS6103.png"],
    "5" => ["name"=>"Exclusive Luxuries Showpiece for Home Décor – SPML003A","price"=>"৳899","img"=>"photo/Exclusive Luxuries Showpiece for Home Décor – SPML003A.png"],
    "6" => ["name"=>"Exclusive Luxuries Table Clock for Home Décor – SPML013A","price"=>"৳1250","img"=>"photo/Exclusive Luxuries Table Clock for Home Décor – SPML013A.png"],
    "7" => ["name"=>"Wall showpiece","price"=>"৳600","img"=>"photo/Wall showpiece.png"],
    "8" => ["name"=>"Xtore Hand Crafted Swan Pair Home Decor Figurine","price"=>"৳1999","img"=>"photo/Xtore Hand Crafted Swan Pair Home Decor Figurine.png"],
    "9"=>["name"=>"Wind Chime Door Bell","price"=>"৳165","img"=>"photo/id 9.png"],
    "10"=>["name"=>"Multicolour Hariken Candle","price"=>"৳450","img"=>"photo/id 10.png"],
    "11"=>["name"=>"Showpiece - SE CYCLE","price"=>"৳199","img"=>"photo/id 11.jpg"],
    "12"=>["name"=>"Cute Couple Decorative Showpiece Lighting System Gift Item","price"=>"৳150","img"=>"photo/Cute Couple Decorative Showpiece Lighting System Gift Item.png"],
    "15" => ["name"=>"Exclusive Luxuries Flower Vase for Home Décor-012A","price"=>"৳2,050","img"=>"photo/Exclusive Luxuries Flower Vase for Home Décor3.png"],
    "16" => ["name"=>"Exclusive Luxuries Flower Vase for Home Décor-013A","price"=>"৳2,499","img"=>"photo/Exclusive Luxuries Flower Vase for Home Décor2.png"],
    "17" => ["name"=>"Exclusive Luxuries Flower Vase for Home Décor-014A","price"=>"৳1,500","img"=>"photo/Exclusive Luxuries Flower Vase for Home Décor.png"],
    "18" => ["name"=>"Exclusive Luxuries Flower Vase for Home Décor – SPML015A","price"=>"৳2,100","img"=>"photo/Exclusive Luxuries Flower Vase for Home Décor – SPML015A.png"],
    "19" => ["name"=>"Exclusive Luxuries Flower Vase for Home Décor – SPML011A","price"=>"৳1,700","img"=>"photo/Exclusive Luxuries Flower Vase for Home Décor – SPML011A.png"],
    "20" => ["name"=>"Exclusive Luxuries Flower Vase for Home Décor – SPML008A","price"=>"৳1,600","img"=>"photo/Exclusive Luxuries Flower Vase for Home Décor – SPML008A.png"],
    "21" => ["name"=>"Exclusive Luxuries Flower Vase for Home Décor – SPML007A","price"=>"৳900","img"=>"photo/Exclusive Luxuries Flower Vase for Home Décor – SPML007A.png"],
    "22" => ["name"=>"Exclusive Luxuries Flower Vase for Home Décor - SPML004A","price"=>"৳2,550","img"=>"photo/Exclusive Luxuries Flower Vase for Home Décor – SPML004A.png"],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Shopping Cart - DecoCrafto</title>
<link rel="stylesheet" href="style.css?v=2">
<link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css" />
</head>
<body>

<!-- Header -->
<section id="header">
  <a href="index.php"><img src="photo/new logo.png" class="nav-logo" alt="logo"/></a>
  <div>
    <ul id="navbar">
      <li><a href="index.php">Home</a></li>
      <li><a href="index.php#shop">Shop</a></li>
      <li><a href="cart.php" class="active"><i class="fal fa-shopping-bag"></i> Cart <span class="quantity"><?php echo cart_count(); ?></span></a></li>
    </ul>
  </div>
</section>
<div id="cartspace"></div>

<!-- Cart Section -->
<section id="cart" class="section-p1">
  <h2>Your Cart</h2>
  <?php if(empty($_SESSION['cart'])): ?>
    <p>Your cart is empty.</p>
  <?php else: ?>
    <table>
      <tr>
        <th>Image</th>
        <th>Name</th>
        <th>Price</th>
        <th>Quantity</th>
        <th>Total</th>
        <th>Action</th>
      </tr>
      <?php
      $grand_total = 0;
      foreach($_SESSION['cart'] as $id=>$qty):
          $product = $products[$id];
          $price_num = floatval(str_replace([',','৳'],'', $product['price']));
          $total = $price_num * $qty;
          $grand_total += $total;
      ?>
      <tr>
        <td><img src="<?php echo $product['img']; ?>" width="50"></td>
        <td><?php echo $product['name']; ?></td>
        <td><?php echo $product['price']; ?></td>
        <td><?php echo $qty; ?></td>
        <td>৳<?php echo number_format($total,2); ?></td>
        <td><a href="cart.php?remove=<?php echo $id; ?>">Remove</a></td>
      </tr>
      <?php endforeach; ?>
      <tr>
        <td colspan="4" style="text-align:right;"><strong>Grand Total:</strong></td>
        <td colspan="2"><strong>৳<?php echo number_format($grand_total,2); ?></strong></td>
      </tr>
    </table>
    <br>
    <a href="cart.php?clear=1"><button>Clear Cart</button></a>
    <a href="checkout.php"><button>Checkout</button></a>
  <?php endif; ?>
</section>

</body>
</html>
