<?php
    session_start();
    $database_name = "Products_details";
    $con = mysqli_connect("localhost","root","",$database_name);

    if(!isset($_SESSION["cart"])){
        header("location: Cart.php");
        exit();
    }

    $total = 0;
    foreach ($_SESSION["cart"] as $value) {
        $total += $value["item_quantity"] * $value["product_price"];
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Payment | The Tiles Studio</title>

   <link rel="stylesheet" href="https://unpkg.com/swiper@7/swiper-bundle.min.css" />
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
   <link rel="stylesheet" href="css/style.css">

   <style>
      .payment-section { padding: 6rem 10%; text-align: center; }
      .payment-section h1 { font-size: 4rem; color: var(--black); margin-bottom: 1rem; }
      .payment-section p { font-size: 1.7rem; color: var(--light-black); margin-bottom: 0.5rem; }
      .total-amount { font-size: 3rem; color: var(--main-color); font-weight: bold; margin: 2rem 0 4rem; }
      .payment-options { display: flex; justify-content: center; gap: 3rem; flex-wrap: wrap; }
      .payment-card {
         background: var(--white);
         border: var(--border);
         box-shadow: var(--box-shadow);
         padding: 4rem 3rem;
         width: 25rem;
         text-align: center;
         transition: .2s linear;
         cursor: pointer;
         text-decoration: none;
      }
      .payment-card:hover { transform: translateY(-0.5rem); box-shadow: 0 1rem 2rem rgba(0,0,0,.15); background: var(--black); }
      .payment-card:hover i, .payment-card:hover h3, .payment-card:hover p { color: var(--white); }
      .payment-card i { font-size: 5rem; color: var(--main-color); margin-bottom: 1.5rem; display: block; }
      .payment-card h3 { font-size: 2rem; color: var(--black); margin-bottom: 0.5rem; }
      .payment-card p { font-size: 1.4rem; color: var(--light-black); }
      .back-btn { display: inline-block; margin-top: 4rem; font-size: 1.5rem; }
   </style>
</head>
<body>

<!-- header section starts -->
<section class="header">
   <img src="images/logo6.png">
   <nav class="navbar">
      <a href="home.php">home</a>
      <a href="about.php">about</a>
      <a href="products.php">Products</a>
      <a href="Cart.php">Cart</a>
      <?php if(isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true): ?>
         <a href="logout.php">Logout</a>
      <?php else: ?>
         <a href="login.php">Login</a>
      <?php endif; ?>
   </nav>
   <div id="menu-btn" class="fas fa-bars"></div>
</section>
<!-- header section ends -->

<div class="payment-section">
   <h1><i class="fas fa-shopping-bag"></i> Checkout</h1>
   <p>Order Total</p>
   <div class="total-amount">$ <?php echo number_format($total, 2); ?></div>

   <p style="font-size:1.8rem; color:var(--black); margin-bottom:3rem;">Choose your payment method</p>

   <div class="payment-options">
      <a href="onlinepay.php" class="payment-card">
         <i class="fas fa-credit-card"></i>
         <h3>Pay Online</h3>
         <p>Credit / Debit Card</p>
      </a>
      <a href="COD.php" class="payment-card">
         <i class="fas fa-money-bill-wave"></i>
         <h3>Cash on Delivery</h3>
         <p>Pay when you receive</p>
      </a>
   </div>

   <a href="Cart.php" class="btn back-btn"><i class="fas fa-arrow-left"></i> Go Back to Cart</a>
</div>

<!-- footer section starts -->
<section class="footer">
   <div class="box-container">
      <div class="box">
         <h3>quick links</h3>
         <a href="home.php"><i class="fas fa-angle-right"></i> home</a>
         <a href="about.php"><i class="fas fa-angle-right"></i> about</a>
         <a href="products.php"><i class="fas fa-angle-right"></i> products</a>
      </div>
      <div class="box">
         <h3>extra links</h3>
         <a href="feedback.php"><i class="fas fa-angle-right"></i> Feedback</a>
         <a href="about.php"><i class="fas fa-angle-right"></i> About</a>
         <a href="img.php"><i class="fas fa-angle-right"></i> Images</a>
         <a href="location.php"><i class="fas fa-map"></i> Google Map Location</a>
      </div>
      <div class="box">
         <h3>contact info</h3>
         <a href="#"><i class="fas fa-phone"></i> +91-8669212719</a>
         <a href="#"><i class="fas fa-phone"></i> +91-9822217705</a>
         <a href="#"><i class="fas fa-envelope"></i> omjagtap2991@gmail.com</a>
         <a href="#"><i class="fas fa-envelope"></i> rutujapawar434@gmail.com</a>
         <a href="#"><i class="fas fa-map"></i> Plot No.C 1/1-B, Akkalkot Road MIDC, Solapur</a>
      </div>
      <div class="box">
         <h3>follow us</h3>
         <a href="http://www.facebook.com/Tile-Studio-Solapur-143028776306069/"><i class="fab fa-facebook-f"></i> facebook</a>
         <a href="#"><i class="fab fa-twitter"></i> twitter</a>
         <a href="http://instagram.com/tile_studio_solapur?igshid=YmMyMTA2M2Y"><i class="fab fa-instagram"></i> instagram</a>
      </div>
   </div>
   <div class="credit">created by <span>Mr. Omkar & Miss. Rutuja</span> | all rights reserved!</div>
</section>
<!-- footer section ends -->

<script src="https://unpkg.com/swiper@7/swiper-bundle.min.js"></script>
<script src="js/script.js"></script>

</body>
</html>
