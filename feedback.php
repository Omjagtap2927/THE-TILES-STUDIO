<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Feedback | The Tiles Studio</title>

   <link rel="stylesheet" href="https://unpkg.com/swiper@7/swiper-bundle.min.css" />
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
   <link rel="stylesheet" href="css/style.css">
   <style>
      .feedback-intro {
         max-width: 75rem;
         margin: 0 auto 2.5rem;
         color: var(--light-black);
         font-size: 1.6rem;
         line-height: 1.8;
         text-align: center;
      }

      .feedback-form {
         max-width: 90rem;
         margin: 0 auto;
         border-radius: .8rem;
         box-shadow: var(--box-shadow);
      }

      .feedback-form .flex .inputBox {
         flex: 1 1 36rem;
      }

      .feedback-form label {
         display: block;
         color: var(--black);
         font-size: 1.6rem;
      }

      .feedback-form input,
      .feedback-form select,
      .feedback-form textarea {
         width: 100%;
         margin-top: .8rem;
         padding: 1.2rem 1.4rem;
         border: var(--border);
         background: var(--white);
         color: var(--black);
         font-size: 1.6rem;
         text-transform: none;
      }

      .feedback-form textarea {
         min-height: 18rem;
         resize: vertical;
      }

      .feedback-form input:focus,
      .feedback-form select:focus,
      .feedback-form textarea:focus {
         border-color: var(--main-color);
         box-shadow: 0 0 0 .2rem rgba(142, 68, 173, .15);
      }

      .feedback-form .btn {
         margin-top: 2rem;
      }

      .feedback-success {
         max-width: 90rem;
         margin: 0 auto 2rem;
         padding: 1.5rem 2rem;
         border-left: .5rem solid #2e8b57;
         border-radius: .4rem;
         background: #eaf7ef;
         color: #205b37;
         font-size: 1.6rem;
      }
   </style>
</head>
<body>

<section class="header">
   <img src="images/logo6.png" alt="The Tiles Studio">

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

<section class="booking">
   <h2 class="heading-title">We value your feedback</h2>
   <p class="feedback-intro">Tell us about your experience at The Tiles Studio. Your feedback helps us improve our products and service.</p>

   <?php if(isset($_GET["submitted"]) && $_GET["submitted"] === "1"): ?>
      <p class="feedback-success" role="status" aria-live="polite">
         <i class="fas fa-check-circle"></i> Thank you. Your feedback was submitted successfully.
      </p>
   <?php endif; ?>

   <form class="book-form feedback-form" action="feedback_form.php" method="post">
      <div class="flex">
         <div class="inputBox">
            <label for="fname">First name</label>
            <input type="text" id="fname" name="fname" placeholder="Enter your first name" autocomplete="given-name" required>
         </div>

         <div class="inputBox">
            <label for="lname">Last name</label>
            <input type="text" id="lname" name="lname" placeholder="Enter your last name" autocomplete="family-name" required>
         </div>

         <div class="inputBox">
            <label for="mailid">Email address</label>
            <input type="email" id="mailid" name="mailid" placeholder="you@example.com" autocomplete="email" required>
         </div>

         <div class="inputBox">
            <label for="country">Country</label>
            <select id="country" name="country" required>
               <option value="" selected disabled>Select your country</option>
               <option value="australia">Australia</option>
               <option value="canada">Canada</option>
               <option value="usa">USA</option>
               <option value="russia">Russia</option>
               <option value="japan">Japan</option>
               <option value="india">India</option>
               <option value="china">China</option>
            </select>
         </div>

         <div class="inputBox">
            <label for="subject">Your feedback</label>
            <textarea id="subject" name="subject" placeholder="Share your experience or suggestions..." required></textarea>
         </div>
      </div>

      <button type="submit" class="btn" name="send">
         Submit feedback <i class="fas fa-paper-plane"></i>
      </button>
   </form>
</section>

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
         <a href="About.php"><i class="fas fa-angle-right"></i> About</a>
         <a href="img.php"><i class="fas fa-angle-right"></i> Images</a>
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
