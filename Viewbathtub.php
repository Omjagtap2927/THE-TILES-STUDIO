<?php
    session_start();
    $database_name = "Products_details";
    $con = mysqli_connect("localhost","root","",$database_name);
?>
<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Bath Tub | The Tiles Studio</title>

   <link rel="stylesheet" href="https://unpkg.com/swiper@7/swiper-bundle.min.css" />
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
   <link rel="stylesheet" href="css/style.css">

   <style>
      .product-box {
         border: var(--border);
         box-shadow: var(--box-shadow);
         background: var(--white);
         text-align: center;
         padding: 2rem;
         transition: .2s linear;
      }
      .product-box:hover { transform: translateY(-0.5rem); box-shadow: 0 1rem 2rem rgba(0,0,0,.15); }
      .product-box img { width: 100%; height: 20rem; object-fit: cover; margin-bottom: 1rem; }
      .product-box h3 { font-size: 1.8rem; color: var(--black); margin-bottom: 0.5rem; }
      .product-box .price { font-size: 1.7rem; color: var(--main-color); margin-bottom: 1rem; }
      .product-box input[type="number"] { width: 60%; padding: 0.6rem; font-size: 1.4rem; border: none; text-align: center; margin-bottom: 1rem; background: #4a4a4a; color: var(--white); border-radius: 0.3rem; }
      .product-box input[type="submit"] { background: var(--black); color: var(--white); padding: 0.8rem 2rem; font-size: 1.4rem; cursor: pointer; border: none; transition: .2s linear; }
      .product-box input[type="submit"]:hover { background: var(--main-color); }
      .products-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(25rem, 1fr)); gap: 2rem; }
      .info-section { background: var(--light-bg); padding: 4rem 10%; }
      .info-section h2 { font-size: 2.5rem; color: var(--black); margin-bottom: 1rem; }
      .info-section h3 { font-size: 2rem; color: var(--main-color); margin: 2rem 0 0.5rem; }
      .info-section p  { font-size: 1.5rem; color: var(--light-black); line-height: 2; }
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

<!-- info section -->
<div class="info-section">
   <h2>Why do you Need a Bathroom with Bathtub?</h2>

   <h3>Resale value</h3>
   <p>The more furnished and feature-rich your house is the more resale value it incurs. Surveys also state that most home buyers look at the bathroom aesthetics and appeal to evaluate their interest in the purchase. Hence, having a bathroom with bathtub will any day be more valuable than just a bathroom with a showerhead.</p>

   <h3>Maximise compact space</h3>
   <p>The situation in India is such that most are compact homes and hence bathrooms are also compact. Bathroom bathtubs are a great way to harness luxury in a limited bath space. Round luxury bathtubs can also be fitted in the master bathroom to alleviate the plush factor.</p>

   <h3>Best for relaxing</h3>
   <p>In the presence of luxury bathtubs or even a simple bath tub, you can unwind after a long tiring day by soaking in the warmth of the water and fragrance of a bath bomb surrounding you. It is a perfect investment for the ultimate rejuvenation.</p>

   <h3>Best for kids in the family</h3>
   <p>A fun and creative bathroom design idea for your toddler is to have a bathtub! It makes the whole act of bathing easier and enjoyable for kids. It is safer as they are comfortably placed inside the tub.</p>
</div>

<!-- products section starts -->
<section class="packages">
   <h1 class="heading-title">Bath Tub</h1>
   <div class="products-grid">
      <?php
         $query = "SELECT * FROM image WHERE id=7 OR id=8";
         $result = mysqli_query($con, $query);
         if(mysqli_num_rows($result) > 0){
            while($row = mysqli_fetch_array($result)){ ?>
               <div class="product-box">
                  <img src="<?php echo $row['image']; ?>" alt="<?php echo $row['pname']; ?>">
                  <h3><?php echo $row['pname']; ?></h3>
                  <p class="price">$ <?php echo $row['price']; ?></p>
                  <form method="post" action="Cart.php?action=add&id=<?php echo $row['id']; ?>">
                     <input type="number" name="quantity" value="1" min="1">
                     <input type="hidden" name="hidden_name" value="<?php echo $row['pname']; ?>">
                     <input type="hidden" name="hidden_price" value="<?php echo $row['price']; ?>">
                     <input type="submit" name="add" value="Add to Cart">
                  </form>
               </div>
      <?php }} ?>
   </div>
</section>
<!-- products section ends -->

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
