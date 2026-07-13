<?php
session_start();

// Initialize cart if not set
if(!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Add to cart logic
if(isset($_GET['add_to_cart'])) {
    $product_id = $_GET['add_to_cart'];
    if(isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id]++;
    } else {
        $_SESSION['cart'][$product_id] = 1;
    }
    header("Location: product-details.php?id=".$product_id); // reload page
    exit();
}

// Function to count total items in cart
function cart_count() {
    return array_sum($_SESSION['cart']);
}

// Define products
$products = [
    "1" => [
        "name" => "2D Fairy and Moon Acrylic Tabletop Decor",
        "brand" => "DecoCrafto",
        "price" => "৳1,698",
        "desc" => "Specification:<br>
                  Material: Acrylic <br>
                  Size: 17x14cm (approx.) <br>
                  Quantity: 1/2pcs <br>
                  Note:<br>
                  1. Due to the light and screen difference, the item's color may be slightly different from the pictures.<br>
                  2. Please allow 0.5-2 mm differences due to manual measurement.
                  ",
        "img" => "photo/id 1.png"
    ],
    "2" => [
        "name" => "Decorative Marble and Stone Showpiece",
        "brand" => "DecoCrafto",
        "price" => "৳1,500",
        "desc" => " Figure: Gold-finished metal (abstract human shape)<br>
                    Stone: Natural polished blue agate slice<br>
                    Base: White marble / marble-style resin block<br>
                    Minimalist and abstract sculptural figures<br>
                    Modern luxury<br>
                    Height: 20–28 cm (varies by figure)<br>
                    Base size: 6–8 cm square<br>
                    Agate slice: 10–15 cm<br>
                    Living room decoration<br>
                    Office desk or shelf display
                    ",
        "img" => "photo/Decorative Marble and Stone Showpiece.png"
    ],
    "3" => [
        "name" => "Elegant Gold & Crystal Beaded Dome Table Lamp",
        "brand" => "DecoCrafto",
        "price" => "৳4,350",
        "desc" =>"Design: Features a dome-shaped shade with cascading, tear-drop crystal accents for a glamorous, chandelier-like effect. The base is an ornate, caged design filled with the same crystal-look beads.<br>
                  Aesthetic: Ideal for adding a touch of luxury, sophistication, and vintage flair to bedrooms, living rooms, entryways, or studies.<br>
                  Height (H): 19 inches<br>
                  Length/Width (L): 10 inches<br>
                  ID:17884
                      ",
        "img" => "photo/Elegant Gold & Crystal Beaded Dome Table Lamp.png"
    ],
    "4" => [
        "name" => "Exclusive Luxuries Showpiece for Home Décor – MS6103",
        "brand" => "DecoCrafto",
        "price" => "৳499",
        "desc" => "•Elegant three-section serving dish with clear textured glass bowls and gold-trimmed rims.<br>
                  •	Bowls arranged in a triangular layout around a gold-toned, branch-like metal structure with small reddish-brown bud ornaments.<br>
                  •	Studio-style photo on a plain white background with soft, even lighting.<br>
                  •	Design blends minimalism with nature-inspired details, creating a refined and luxurious look.
                  ",
        "img" => "photo/Exclusive Luxuries Showpiece for Home Décor – MS6103.png"
    ],
    "5" => [
        "name" => "Exclusive Luxuries Showpiece for Home Décor – SPML003A",
        "brand" => "DecoCrafto",
        "price" => "৳899",
        "desc" => "Material: Metal (gold and black finish).<br>
                  Color: Combination of gold and black.<br>
                  Design: Planet-themed decorative sculpture, possibly with a stand or orbital rings.<br>
                  Size: Compact tabletop décor (specify dimensions if available).<br>
                  Finish: Polished metallic surface with elegant contrast between gold and black.<br>
                  Use: Ideal for desks, shelves, or living room display. <br>
                  Style: Modern, artistic, and contemporary.<br>
                  Packaging: Sold as a single showpiece.<br>
                  Care: Wipe with a soft cloth to maintain shine and prevent tarnish.
                  ",
        "img" => "photo/Exclusive Luxuries Showpiece for Home Décor – SPML003A.png"
    ],
    "6" => [
        "name" => "Exclusive Luxuries Table Clock for Home Décor – SPML013A",
        "brand" => "DecoCrafto",
        "price" => "৳1250",
        "desc" => "Material: Metal (gold-tone finish).<br>
                  Color: Gold.<br>
                  Design: Elegant, decorative table clock with classic or modern style.<br>
                  Size: Compact tabletop size (specify dimensions if available).<br>
                  Clock Type: Analog with hour, minute, and second hands.<br>
                  Finish: Polished metallic surface for a luxurious look.<br>
                  Use: Ideal for desk, shelf, mantelpiece, or living room décor.<br>
                  Style: Sophisticated, elegant, and ornamental.<br>
                  Battery: Requires standard battery (specify type if known).<br>
                  Care: Wipe with a soft cloth to maintain shine.
                  ",
        "img" => "photo/Exclusive Luxuries Table Clock for Home Décor – SPML013A.png"
    ],
    "7" => [
        "name" => "Wall showpiece",
        "brand" => "DecoCrafto",
        "price" => "৳600",
        "desc" => "Material: Wood / MDF / Metal (specify type).<br>
                  Color: White.<br>
                  Design: Minimalist, modern wall-mounted rack.<br>
                  Shelves: Single or multiple tiers for display.<br>
                  Size: Specify dimensions (length × width × height).<br>
                  Weight Capacity: Suitable for lightweight décor items or showpieces.<br>
                  Finish: Smooth, painted surface for easy cleaning. <br>
                  Installation: Wall-mounted with screws/brackets (hardware included). <br>
                  Use: Ideal for displaying showpieces, small plants, or collectibles.<br>
                  Style: Elegant, contemporary, and decorative.
                  ",
        "img" => "photo/Wall showpiece.png"
    ],
    "8" => [
        "name" => "Xtore Hand Crafted Swan Pair Home Decor Figurine",
        "brand" => "DecoCrafto",
        "price" => "৳1999",
        "desc" => "Material: Glass and Metal<br>
                  Color: Blue (with possible gradient or glossy finish).<br>
                  Design: Pair of duck-shaped figurines with smooth, sleek contours.<br>
                  Size: Small to medium (specify exact dimensions if available).<br>
                  Finish: Polished and reflective surface.<br>
                  Use: Decorative tabletop, shelf, or mantelpiece ornament.<br>
                  Style: Elegant, minimalist, and modern décor accent.<br>
                  Packaging: Sold as a set of two.<br>
                  Care: Wipe with a soft cloth; handle with care to avoid breakage.
                  ",
        "img" => "photo/Xtore Hand Crafted Swan Pair Home Decor Figurine.png"
    ],
    "9" => [
        "name"  => "Wind Chime Door Bell",
        "brand" => "DecoCrafto",
        "price" => "৳165",
        "desc"  => "Product Type: Hanging Door Bells 3 Copper Wind <br>
                      Chimes for Outdoor Living Yard Garden Decoration<br>
                      Products: Wind Chime<br>
                      For: Wall Hanging Decoration<br>
                      Height: 43cm/16.93 inch<br>
                      Material: Copper<br>
                      Color: As pi
                      ",
        "img"   => "photo/id 9.png"
    ],

    "10" => [
        "name"  => "Multicolour Hariken Candle",
        "brand" => "DecoCrafto",
        "price" => "৳450",
        "desc"  => "Product details of Stand& Hariken Candel Showpiece Black and Pink<br>
                    Product Type: Hariken Showpiece<br>
                    Color: Black and Pink,blue<br>
                    Main Material: Metal<br>
                    Uncommon Gift Item<br>
                    Unique and Attractive Design<br>
                    Quantity:1Pcs
                    ",
        "img"   => "photo/id 10.png"
    ],

    "11" => [
        "name"  => "Showpiece - SE CYCLE",
        "brand" => "DecoCrafto",
        "price" => "৳199",
        "desc"  => "A decorative white tricycle holds a wooden box filled with orange and white artificial flowers and green leaves.<br>
                    The tricycle is made of thin white metal rods with decorative wheels.<br>
                    Photo is clean, close-up, and softly lit, with a slightly reflective surface and neutral background.<br>
                    Overall mood: simple, warm, inviting, and aesthetically pleasing.
                    ",
        "img"   => "photo/id 11.jpg"
    ],

    "12" => [
        "name"  => "Cute Couple Decorative Showpiece Lighting System Gift Item",
        "brand" => "DecoCrafto",
        "price" => "৳150",
        "desc"  => "Wooden base and couple figures<br>
                    Romantic gift for Valentine’s Day, Anniversary, Birthday<br>
                    Table décor item for bedroom, office, living room<br>
                    Decorative keepsake for couples<br>
                    Height: 6–8 inches<br>
                    Width: 3–4 inches
                    ",
        "img"   => "photo/Cute Couple Decorative Showpiece Lighting System Gift Item.png"
    ],



    "15" => [
        "name" => "Exclusive Luxuries Flower Vase for Home Décor-012A",
        "brand" => "DecoCrafto",
        "price" => "৳2,050",
        "desc" => " High Quality Metal Body<br>
                    Glass Candle or Flower Holder<br>
                    Large= 10.8in by 4.4in<br>
                    Medium= 7.8in by 4.4in<br>
                    Flowers/Candles not Included
                    ",
        "img" => "photo/Exclusive Luxuries Flower Vase for Home Décor3.png"
    ],
    "16" => [
        "name" => "Exclusive Luxuries Flower Vase for Home Décor-013A",
        "brand" => "DecoCrafto",
        "price" => "৳2,499",
        "desc" => "Material: Ceramic.<br>
                  Color: Teal / Multi-color (specify exact colors).<br>
                    Design: Sculpted or textured floral motifs, 3D embellishments.<br>
                    Set Includes: Three vases of varying shapes – tall, medium (arched), and small (round/spherical).<br>
                    Size: Tall vase (largest), arched vase (medium), round vase (smallest).<br>
                    Finish: Glossy or matte.<br>
                    Accents: Optional gold trim or decorative detailing.<br>
                    Use: Ideal for indoor décor, table centerpiece, or shelf display.<br>
                    Style: Elegant, modern, and artistic.<br>
                    Care: Wipe with a soft cloth; avoid harsh chemicals.
                    ",
        "img" => "photo/Exclusive Luxuries Flower Vase for Home Décor2.png"
    ],
    "17" => [
        "name" => "Exclusive Luxuries Flower Vase for Home Décor-014A",
        "brand" => "DecoCrafto",
        "price" => "৳1,500",
        "desc" => "Material: premium plastic<br>
                    Color: Teal (or specify).<br>
                    Design: Sculpted or textured floral motifs, 3D embellishments.<br>
                    Shape: Available in tall, arched, or round/spherical forms.<br>
                    	Size: Varies – tall vase (largest), arched vase (medium), round vase (smallest).<br>
                    	Finish: Glossy or matte.<br>
                    	Accents: Optional gold trim or decorative figurines.<br>
                    	Use: Indoor décor, table centerpiece, or shelf display.
                    ",
        "img" => "photo/Exclusive Luxuries Flower Vase for Home Décor.png"
    ],
    "18" => [
        "name" => "Exclusive Luxuries Flower Vase for Home Décor – SPML015A",
        "brand" => "DecoCrafto",
        "price" => "৳2,100",
        "desc" => "Material: Metal (gold-colored finish) and artificial plant.<br>
                        Color: Gold (metal) with green foliage (plant).<br>
                        Design: Tree-shaped stand holding a plant; decorative and elegant.<br>
                        Size: Tabletop or shelf décor (specify dimensions if available).<br>
                        Finish: Polished metallic surface for a luxurious look.<br>
                        Use: Ideal for living room, office, or bedroom décor.<br>
                        Style: Modern, artistic, and nature-inspired.<br>
                        Care: Wipe metal with a soft cloth; clean artificial plant as needed.
                        ",
        "img" => "photo/Exclusive Luxuries Flower Vase for Home Décor – SPML015A.png"
  ],
    "19" => [
        "name" => "Exclusive Luxuries Flower Vase for Home Décor – SPML011A",
        "brand" => "DecoCrafto",
        "price" => "৳1,700",
        "desc" => "Three glossy dark-teal vases with sculpted white and yellow floral designs.<br>
                    Two tall vases and one round vase; the round one holds green leafy sprigs.<br>
                    All vases rest on metallic gold bases. <br>
                    Displayed on a glass shelf inside a glass display case.<br>
                    Background shows blurred decorative items and a chandelier reflection.<br>
                    Overall mood is refined, artistic, and suitable for a store or exhibition display.
                    ",
        "img" => "photo/Exclusive Luxuries Flower Vase for Home Décor – SPML011A.png"
    ],
    "20" => [
        "name" => "Exclusive Luxuries Flower Vase for Home Décor – SPML008A",
        "brand" => "DecoCrafto",
        "price" => "৳1,600",
        "desc" => "•Still-life setup featuring teal ceramic décor pieces with 3D floral designs.<br>
                    •	Includes a tall vase with pink magnolia-like flowers, a smaller round vase, and a decorative plate.<br>
                    •	Each ceramic piece is topped with a small golden bird figurine.<br>
                    •	Background shows a framed turquoise floral painting and a white faux-brick wall.<br>
                    •	Plate is placed on stacked classic books; a pine cone sits to the left.<br>
                    •	Overall mood is elegant, calm, and decorative with soft lighting highlighting textures.
                    ",
        "img" => "photo/Exclusive Luxuries Flower Vase for Home Décor – SPML008A.png"
    ],
    "21" => [
        "name" => "Exclusive Luxuries Flower Vase for Home Décor – SPML007A",
        "brand" => "DecoCrafto",
        "price" => "৳900",
        "desc" => "•Three teal glass vases of different shapes (tall geometric, round spherical, arched) arranged together.<br>
                  •	A dark textured bowl with three bright oranges adds strong color contrast.<br>
                  •	Tall bare branches placed in the tallest vase for a natural touch.<br>
                  •	Soft, diffused lighting creates gentle shadows and highlights glass textures.<br>
                  •	Minimalist, balanced indoor setup with a calm, neutral background and tablecloth.<br>
                  •	Overall mood: harmonious, tranquil, and aesthetically refined.
                  ",
        "img" => "photo/Exclusive Luxuries Flower Vase for Home Décor – SPML007A.png"
    ],
    "22" => [
        "name" => "Exclusive Luxuries Flower Vase for Home Décor - SPML004A",
        "brand" => "DecoCrafto",
        "price" => "৳2,550",
        "desc" => "•High-quality ceramic or porcelain<br>
                    •	Gold metallic splatter pattern<br>
                    •	Faceted geometric shape with reflective surfaces<br>
                    •	Abstract gold splash pattern<br>
                    •	Available in a set of three sizes — small, medium, and large<br>
                    •	Large: 30–35 cm<br>
                    •	Medium: 25–28 cm<br>
                    •	Small: 18–22 cm<br>
                    •	Modern luxury style suitable for both minimalistic and glamour-themed interiors<br>
                    •	Suitable for high-end living rooms, offices, hotels
                    ",
        "img" => "photo/Exclusive Luxuries Flower Vase for Home Décor – SPML004A.png"
    ]
];

// Get product ID from URL
$id = isset($_GET['id']) ? $_GET['id'] : "1"; // default 1 if no id
$product = isset($products[$id]) ? $products[$id] : null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta http-equiv="X-UA-Compatible" content="IE=edge" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Product Details - DecoCrafto</title>
<link rel="stylesheet" href="style.css?v=2" />
<link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css" />
</head>
<body>

<!-- Header/Navbar -->
<section id="header">
  <a href="index.php"><img src="photo/new logo.png" class="nav-logo" alt="logo"/></a>
  <div>
    <ul id="navbar">
      <li><a href="index.php">Home</a></li>
      <li><a href="index.php#space" class="active">Shop</a></li>
      <li><a href="index.php#banner">Offer</a></li>
      <li><a href="index.php#newsletter">Contact</a></li>
      <li><a href="cart.php"><i class="fal fa-shopping-bag"></i></a>
        <span class="quantity"><?php echo cart_count(); ?></span>
      </li>
    </ul>
  </div>
</section>

<!-- Product Details -->
<section id="product-details" class="section-p1">
  <?php if($product): ?>
  <div class="details-container">
    <div class="image">
      <img src="<?php echo $product['img']; ?>" alt="Product Image" />
    </div>
    <div class="info">
      <h2><?php echo $product['name']; ?></h2>
      <span>Brand: <?php echo $product['brand']; ?></span>
      <div class="star">
        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
      </div>
      <h3>Price: <?php echo $product['price']; ?></h3>
      <p><?php echo $product['desc']; ?></p>
      <a href="product-details.php?id=<?php echo $id; ?>&add_to_cart=<?php echo $id; ?>">
        <button>Add to Cart</button>
      </a>
    </div>
  </div>
  <?php else: ?>
    <p>Product not found!</p>
  <?php endif; ?>
</section>

<!-- Footer -->
<footer class="section-p1">
  <div class="col">
    <a href="#"><img class="logo" src="photo/new logo.png" alt="logo" /></a>
    <h4>Contact</h4>
    <p><strong>Address:</strong> Rajshahi, Bangladesh</p>
    <p><strong>Phone:</strong> +88012345678, +88022334455</p>
    <p><strong>Hours:</strong> 10.00 - 18.00, Mon - Sat</p>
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

</body>
</html>
