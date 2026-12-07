<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Gallery | The Tiles Studio</title>
   <link rel="stylesheet" href="https://unpkg.com/swiper@7/swiper-bundle.min.css" />
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
   <link rel="stylesheet" href="css/style.css">
   <style>
      .header .site-name {
         font-size: 2.5rem;
         color: var(--black);
         font-weight: 600;
      }

      .home-packages {
         background: var(--light-bg);
      }

      .gallery {
         display: grid;
         grid-template-columns: repeat(auto-fit, minmax(22rem, 1fr));
         gap: 1.5rem;
      }

      .gallery img {
         display: block;
         width: 100%;
         aspect-ratio: 4 / 3;
         object-fit: cover;
         border: 5px solid var(--white);
         box-shadow: var(--box-shadow);
      }

      .footer {
         background-image: none;
         background-color: var(--black);
      }
   </style>
</head>
<body>

   <section class="header">
      <a class="site-name" href="home.php">The Tiles Studio</a>

      <nav class="navbar">
         <a href="home.php">home</a>
         <a href="about.php">about</a>
         <a href="products.php">Products</a>
         <a href="Cart.php">Cart</a>
         <?php if(isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true): ?>
            <a href="my_orders.php">My Orders</a>
            <a href="logout.php">Logout</a>
         <?php else: ?>
            <a href="login.php">Login</a>
         <?php endif; ?>
      </nav>

      <div id="menu-btn" class="fas fa-bars"></div>
   </section>

   <main>
      <section class="home-packages">
         <h1 class="heading-title">Gallery</h1>
         <div class="gallery">
            <img src="images/img2.jpg" alt="Gallery image 1" loading="lazy">
            <img src="images/img4.jpg" alt="Gallery image 2" loading="lazy">
            <img src="images/img5.jpg" alt="Gallery image 3" loading="lazy">
            <img src="images/img7.jpg" alt="Gallery image 4" loading="lazy">
            <img src="images/8.jpeg" alt="Gallery image 5" loading="lazy">
            <img src="images/12.jpg" alt="Gallery image 6" loading="lazy">
            <img src="images/13.jpg" alt="Gallery image 7" loading="lazy">
            <img src="images/14.jpg" alt="Gallery image 8" loading="lazy">
            <img src="images/15.jpg" alt="Gallery image 9" loading="lazy">
            <img src="images/16.jpg" alt="Gallery image 10" loading="lazy">
            <img src="images/17.jpg" alt="Gallery image 11" loading="lazy">
            <img src="images/18.jpg" alt="Gallery image 12" loading="lazy">
            <img src="images/19.jpg" alt="Gallery image 13" loading="lazy">
            <img src="images/20.jpg" alt="Gallery image 14" loading="lazy">
            <img src="images/21.jpg" alt="Gallery image 15" loading="lazy">
         </div>
      </section>
   </main>

   <section class="footer">
      <div class="box-container">
         <div class="box">
            <h3>quick links</h3>
            <a href="home.php"><i class="fas fa-angle-right"></i> home</a>
            <a href="about.php"><i class="fas fa-angle-right"></i> about</a>
            <a href="package.php"><i class="fas fa-angle-right"></i> package</a>
            <a href="book.php"><i class="fas fa-angle-right"></i> book</a>
         </div>

         <div class="box">
            <h3>extra links</h3>
            <a href="feedback.php"><i class="fas fa-angle-right"></i> Feedback</a>
            <a href="About.php"><i class="fas fa-angle-right"></i> About</a>
            <a href="location.php"><i class="fas fa-map"></i> Google Map Location</a>
         </div>

         <div class="box">
            <h3>contact info</h3>
            <a href="#"><i class="fas fa-phone"></i> +91-8669212719</a>
            <a href="#"><i class="fas fa-phone"></i> +91-9822217705</a>
            <a href="#"><i class="fas fa-envelope"></i> omjagtap2991@gmail.com</a>
            <a href="#"><i class="fas fa-envelope"></i> rutujapawar434@gmail.com</a>
            <a href="#"><i class="fas fa-map"></i> Plot No.C 1/1-B, Akkalkot Road MIDC, Solapur MIDC, Solapur - 413006, Opposite MIDC Post Office</a>
         </div>

         <div class="box">
            <h3>follow us</h3>
            <a href="http://www.facebook.com/Tile-Studio-Solapur-143028776306069/"><i class="fab fa-facebook-f"></i> facebook</a>
            <a href="twitter.php"><i class="fab fa-twitter"></i> twitter</a>
            <a href="http://instagram.com/tile_studio_solapur?igshid=YmMyMTA2M2Y"><i class="fab fa-instagram"></i> instagram</a>
            <a href="https://www.justdial.com/Solapur/Tile-Studio-Opposite-MIDC-Post-Office-Solapur-MIDC/9999PX217-X217-160511181317-Q6E2_BZDET"><i class="fab fa-justdial"></i> Justdial</a>
         </div>
      </div>

      <div class="credit">created by <span>Mr. Omkar &amp; Miss. Rutuja</span> | all rights reserved!</div>
   </section>

   <script src="https://unpkg.com/swiper@7/swiper-bundle.min.js"></script>
   <script src="js/script.js"></script>
</body>
</html>
