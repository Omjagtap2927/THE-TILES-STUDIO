<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "Products_details");
if(!isset($_SESSION['cart'])){
    header("location: Cart.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Online Payment | The Tiles Studio</title>

    <link rel="stylesheet" href="https://unpkg.com/swiper@7/swiper-bundle.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">

    <style>
        .payment-section { padding: 6rem 10%; }
        .payment-section h1 { font-size: 3.5rem; text-align: center; color: var(--black); margin-bottom: 0.5rem; }
        .payment-section p  { font-size: 1.6rem; text-align: center; color: var(--light-black); margin-bottom: 3rem; }

        .card-form {
            max-width: 520px;
            margin: 0 auto;
            background: var(--white);
            border: var(--border);
            box-shadow: var(--box-shadow);
            padding: 3rem;
        }
        .form-group { margin-bottom: 2rem; }
        .form-group label { display: block; font-size: 1.4rem; color: var(--black); margin-bottom: 0.6rem; font-weight: 500; }
        .form-group input {
            width: 100%;
            padding: 1rem 1.2rem;
            font-size: 1.5rem;
            border: 0.1rem solid #ccc;
            background: #f9f9f9;
            color: var(--black);
            transition: .2s;
        }
        .form-group input:focus { border-color: var(--main-color); background: var(--white); outline: none; }
        .form-group input.error { border-color: #e74c3c; background: #fff5f5; }
        .form-group .error-msg { font-size: 1.2rem; color: #e74c3c; margin-top: 0.4rem; display: none; }

        .card-row { display: flex; gap: 1.5rem; }
        .card-row .form-group { flex: 1; }

        .card-number-row { display: flex; gap: 1rem; }
        .card-number-row input { width: 25%; text-align: center; letter-spacing: 0.2rem; }

        .form-actions { display: flex; gap: 1.5rem; margin-top: 2.5rem; }
        .form-actions a, .form-actions button {
            flex: 1;
            padding: 1.2rem;
            font-size: 1.5rem;
            text-align: center;
            cursor: pointer;
            border: none;
            transition: .2s linear;
        }
        .btn-cancel { background: #e74c3c; color: white; text-decoration: none; display: flex; align-items: center; justify-content: center; }
        .btn-cancel:hover { background: #c0392b; color: white; }
        .btn-pay { background: var(--main-color); color: white; }
        .btn-pay:hover { background: var(--black); }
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
    <h1><i class="fas fa-credit-card"></i> Online Payment</h1>
    <p>Enter your card details below to complete the payment.</p>

    <div class="card-form">

        <!-- Card Number -->
        <div class="form-group">
            <label>Card Number</label>
            <div class="card-number-row">
                <input type="text" id="cn1" maxlength="4" placeholder="0000" oninput="this.value=this.value.replace(/\D/g,''); if(this.value.length==4) document.getElementById('cn2').focus();">
                <input type="text" id="cn2" maxlength="4" placeholder="0000" oninput="this.value=this.value.replace(/\D/g,''); if(this.value.length==4) document.getElementById('cn3').focus();">
                <input type="text" id="cn3" maxlength="4" placeholder="0000" oninput="this.value=this.value.replace(/\D/g,''); if(this.value.length==4) document.getElementById('cn4').focus();">
                <input type="text" id="cn4" maxlength="4" placeholder="0000" oninput="this.value=this.value.replace(/\D/g,'');">
            </div>
            <span class="error-msg" id="cn-error">Please enter a valid 16-digit card number.</span>
        </div>

        <!-- Expiry & CCV -->
        <div class="card-row">
            <div class="form-group">
                <label>Expiry Month</label>
                <input type="text" id="exp-month" maxlength="2" placeholder="MM" oninput="this.value=this.value.replace(/\D/g,'');">
                <span class="error-msg" id="month-error">Enter valid month (01-12).</span>
            </div>
            <div class="form-group">
                <label>Expiry Year</label>
                <input type="text" id="exp-year" maxlength="2" placeholder="YY" oninput="this.value=this.value.replace(/\D/g,'');">
                <span class="error-msg" id="year-error">Enter valid year.</span>
            </div>
            <div class="form-group">
                <label>CVV</label>
                <input type="password" id="cvv" maxlength="3" placeholder="***" oninput="this.value=this.value.replace(/\D/g,'');">
                <span class="error-msg" id="cvv-error">Enter valid 3-digit CVV.</span>
            </div>
        </div>

        <!-- Name on Card -->
        <div class="form-group">
            <label>Name On The Card</label>
            <input type="text" id="card-name" placeholder="Full Name">
            <span class="error-msg" id="name-error">Please enter the name on the card.</span>
        </div>

        <!-- Actions -->
        <div class="form-actions">
            <a href="payment.php" class="btn-cancel"><i class="fas fa-times"></i>&nbsp; Cancel</a>
            <button class="btn-pay" onclick="validateAndPay()"><i class="fas fa-lock"></i> Pay Now</button>
        </div>

    </div>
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

<script>
function showError(id, inputId) {
    document.getElementById(id).style.display = 'block';
    document.getElementById(inputId).classList.add('error');
}
function clearError(id, inputId) {
    document.getElementById(id).style.display = 'none';
    document.getElementById(inputId).classList.remove('error');
}

function validateAndPay() {
    let valid = true;

    // Card number - all 4 fields must have 4 digits
    const cn1 = document.getElementById('cn1').value;
    const cn2 = document.getElementById('cn2').value;
    const cn3 = document.getElementById('cn3').value;
    const cn4 = document.getElementById('cn4').value;
    if(cn1.length != 4 || cn2.length != 4 || cn3.length != 4 || cn4.length != 4) {
        document.getElementById('cn-error').style.display = 'block';
        ['cn1','cn2','cn3','cn4'].forEach(id => document.getElementById(id).classList.add('error'));
        valid = false;
    } else {
        document.getElementById('cn-error').style.display = 'none';
        ['cn1','cn2','cn3','cn4'].forEach(id => document.getElementById(id).classList.remove('error'));
    }

    // Expiry month (01-12)
    const month = parseInt(document.getElementById('exp-month').value);
    if(isNaN(month) || month < 1 || month > 12 || document.getElementById('exp-month').value.length != 2) {
        showError('month-error', 'exp-month'); valid = false;
    } else { clearError('month-error', 'exp-month'); }

    // Expiry year
    const year = document.getElementById('exp-year').value;
    const currentYear = parseInt(new Date().getFullYear().toString().slice(-2));
    if(year.length != 2 || parseInt(year) < currentYear) {
        showError('year-error', 'exp-year'); valid = false;
    } else { clearError('year-error', 'exp-year'); }

    // CVV
    const cvv = document.getElementById('cvv').value;
    if(cvv.length != 3) {
        showError('cvv-error', 'cvv'); valid = false;
    } else { clearError('cvv-error', 'cvv'); }

    // Name
    const name = document.getElementById('card-name').value.trim();
    if(name === '') {
        showError('name-error', 'card-name'); valid = false;
    } else { clearError('name-error', 'card-name'); }

    if(valid) window.location.href = 'COD.php?method=Online';
}
</script>

</body>
</html>
