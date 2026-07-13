<?php
session_start();
include 'db.php'; // database connection

if(!isset($_SESSION['user_id'])){
    // User login na thakle login page e redirect
    header("Location: login.php");
    exit();
}

if(empty($_SESSION['cart'])) {
    header("Location: cart.php");
    exit();
}

// User ID - dhore nisi user login ache
$user_id = $_SESSION['user_id'] ?? 0;

// Products list
$products = [
    "1" => ["name"=>"2D Fairy and Moon Acrylic Tabletop Decor","price"=>"৳1,698"],
    "2" => ["name"=>"Decorative Marble and Stone Showpiece","price"=>"৳1,500"],
    "3" => ["name"=>"Elegant Gold & Crystal Beaded Dome Table Lamp","price"=>"৳4,350"],
    "4" => ["name"=>"Exclusive Luxuries Showpiece for Home Décor – MS6103","price"=>"৳499"],
    "5"  => ["name"=>"Exclusive Luxuries Showpiece for Home Décor – SPML003A","price"=>"৳899"],
    "6"  => ["name"=>"Exclusive Luxuries Table Clock for Home Décor – SPML013A","price"=>"৳1250"],
    "7"  => ["name"=>"Wall showpiece","price"=>"৳600"],
    "8"  => ["name"=>"Xtore Hand Crafted Swan Pair Home Decor Figurine","price"=>"৳1999"],
    "9"  => ["name"=>"Wind Chime Door Bell","price"=>"৳165"],
    "10" => ["name"=>"Multicolour Hariken Candle","price"=>"৳450"],
    "11" => ["name"=>"Showpiece - SE CYCLE","price"=>"৳199"],
    "12" => ["name"=>"Cute Couple Decorative Showpiece Lighting System Gift Item","price"=>"৳150"],
    "15" => ["name"=>"Exclusive Luxuries Flower Vase for Home Décor-012A","price"=>"৳2,050"],
    "16" => ["name"=>"Exclusive Luxuries Flower Vase for Home Décor-013A","price"=>"৳2,499"],
    "17" => ["name"=>"Exclusive Luxuries Flower Vase for Home Décor-014A","price"=>"৳1,500"],
    "18" => ["name"=>"Exclusive Luxuries Flower Vase for Home Décor – SPML015A","price"=>"৳2,100"],
    "19" => ["name"=>"Exclusive Luxuries Flower Vase for Home Décor – SPML011A","price"=>"৳1,700"],
    "20" => ["name"=>"Exclusive Luxuries Flower Vase for Home Décor – SPML008A","price"=>"৳1,600"],
    "21" => ["name"=>"Exclusive Luxuries Flower Vase for Home Décor – SPML007A","price"=>"৳900"],
    "22" => ["name"=>"Exclusive Luxuries Flower Vase for Home Décor - SPML004A","price"=>"৳2,550"],

];

// Grand total
$grand_total = 0;

// Insert each cart item into orders table
foreach($_SESSION['cart'] as $id => $qty){
    if(isset($products[$id])) { // check if product exists
        $product = $products[$id]; // select the current product
        $price_num = floatval(str_replace([',','৳'],'', $product['price']));
        $total = $price_num * $qty;
        $grand_total += $total;

        // Insert into orders table
        $sql = "INSERT INTO orders (user_id, product_id, quantity, price) 
                VALUES ('$user_id', '$id', '$qty', '$price_num')";
        mysqli_query($conn, $sql);
    }
}


// Clear cart after checkout
$_SESSION['cart'] = [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Checkout - DecoCrafto</title>
<link rel="stylesheet" href="style.css?v=2">
</head>
<body>
<section id="checkout" class="section-p1">
<h2>Checkout Complete</h2>
<p>Thank you for your purchase! Your total amount is <strong>৳<?php echo number_format($grand_total,2); ?></strong>.</p>
<a href="index.php"><button>Continue Shopping</button></a>
</section>
</body>
</html>
