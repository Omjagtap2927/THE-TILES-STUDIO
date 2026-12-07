<?php
    session_start();
    if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
        header("location: login.php");
        exit();
    }
    $database_name = "Products_details";
    $con = mysqli_connect("localhost","root","",$database_name);

    if (isset($_POST["add"])){
        if (isset($_SESSION["cart"])){
            $count = count($_SESSION["cart"]);
            $item_array_id = array_column($_SESSION["cart"],"product_id");
            if (!in_array($_GET["id"],$item_array_id)){
                $count = count($_SESSION["cart"]);
                $item_array = array(
                    'product_id' => $_GET["id"],
                    'item_name' => $_POST["hidden_name"],
                    'product_price' => $_POST["hidden_price"],
                    'item_quantity' => $_POST["quantity"],
                );
                $_SESSION["cart"][$count] = $item_array;
                echo '<script>showCartModal();</script>';
            }else{
                echo '<script>showCartModal("already");</script>';
            }
        }else{
            $item_array = array(
                'product_id' => $_GET["id"],
                'item_name' => $_POST["hidden_name"],
                'product_price' => $_POST["hidden_price"],
                'item_quantity' => $_POST["quantity"],
            );
            $_SESSION["cart"][0] = $item_array;
            echo '<script>showCartModal();</script>';
        }
    }

    if (isset($_GET["action"])){
        if ($_GET["action"] == "delete"){
            foreach ($_SESSION["cart"] as $keys => $value){
                if ($value["product_id"] == $_GET["id"]){
                    unset($_SESSION["cart"][$keys]);
                    echo '<script>alert("Product has been Removed...!")</script>';
                    echo '<script>window.location="Cart.php"</script>';
                }
            }
        }
        if ($_GET["action"] == "empty"){
            unset($_SESSION["cart"]);
            echo '<script>window.location="Cart.php"</script>';
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart | The Tiles Studio</title>

    <link rel="stylesheet" href="https://unpkg.com/swiper@7/swiper-bundle.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">

    <style>
        .cart-section { padding: 5rem 10%; }
        .cart-section h2 { font-size: 3rem; text-align: center; margin-bottom: 3rem; color: var(--black); }

        .cart-table { width:100%; border-collapse:collapse; font-size:1.5rem; box-shadow:0 0.2rem 1rem rgba(0,0,0,0.08); }
        .cart-table thead tr { background:var(--black); color:var(--white); }
        .cart-table th { padding:1.4rem 1.6rem; text-align:center; font-weight:600; letter-spacing:0.05rem; }
        .cart-table tbody tr { border-bottom:0.1rem solid #e8e8e8; transition:background .2s; }
        .cart-table tbody tr:last-child { border-bottom:none; }
        .cart-table tbody tr:hover { background:#faf7fd; }
        .cart-table td { padding:1.2rem 1.6rem; text-align:center; color:var(--black); vertical-align:middle; }
        .cart-table tfoot tr { background:#f5f0fa; }
        .cart-table tfoot td { padding:1.4rem 1.6rem; font-size:1.7rem; font-weight:700; color:var(--black); }

        .qty-control { display:inline-flex; align-items:center; gap:0; border:0.15rem solid #ddd; border-radius:0.3rem; overflow:hidden; }
        .qty-btn { background:var(--black); color:var(--white); border:none; width:3.2rem; height:3.2rem; font-size:1.8rem; cursor:pointer; transition:.2s; line-height:1; display:flex; align-items:center; justify-content:center; }
        .qty-btn:hover { background:var(--main-color); }
        .qty-display { width:4rem; text-align:center; font-size:1.5rem; font-weight:600; color:var(--black); background:#fff; border:none; border-left:0.15rem solid #ddd; border-right:0.15rem solid #ddd; height:3.2rem; line-height:3.2rem; }

        .remove-btn { color:#e74c3c; font-size:1.4rem; cursor:pointer; background:none; border:none; transition:.2s; }
        .remove-btn:hover { color:#c0392b; transform:scale(1.1); }

        .cart-actions { margin-top:2.5rem; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:1rem; }
        .btn-cart { display:inline-block; padding:1rem 2.5rem; font-size:1.5rem; cursor:pointer; border:none; border-radius:0.3rem; text-decoration:none; transition:.2s; }
        .btn-danger  { background:#e74c3c; color:white; }
        .btn-warning { background:#f39c12; color:white; }
        .btn-success { background:#2ecc71; color:white; }
        .btn-cart:hover { opacity:0.85; }

        .empty-cart { text-align:center; padding:6rem 2rem; }
        .empty-cart i { font-size:8rem; color:#ccc; }
        .empty-cart h3 { font-size:2.5rem; color:#999; margin:2rem 0 1rem; }
        .empty-cart p { font-size:1.6rem; color:#bbb; margin-bottom:2rem; }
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
            <a href="my_orders.php">My Orders</a>
            <a href="logout.php">Logout</a>
        <?php else: ?>
            <a href="login.php">Login</a>
        <?php endif; ?>
    </nav>
    <div id="menu-btn" class="fas fa-bars"></div>
</section>
<!-- header section ends -->

<div class="cart-section">
    <h2><i class="fas fa-shopping-cart"></i> Shopping Cart</h2>

    <?php if(empty($_SESSION["cart"])): ?>
        <div class="empty-cart">
            <i class="fas fa-shopping-cart"></i>
            <h3>Your cart is empty!</h3>
            <p>Looks like you haven't added anything yet.</p>
            <a href="products.php" class="btn">Start Shopping</a>
        </div>
    <?php else: ?>
        <table class="cart-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Product Name</th>
                    <th>Unit Price</th>
                    <th>Quantity</th>
                    <th>Subtotal</th>
                    <th>Remove</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $total = 0;
                $sr = 1;
                foreach ($_SESSION["cart"] as $key => $value):
                    $subtotal = $value["item_quantity"] * $value["product_price"];
                    $total += $subtotal;
                ?>
                <tr id="row-<?php echo $value['product_id']; ?>">
                    <td><?php echo $sr++; ?></td>
                    <td style="text-align:left; font-weight:500;"><?php echo htmlspecialchars($value["item_name"]); ?></td>
                    <td>&#8377; <?php echo number_format($value["product_price"], 2); ?></td>
                    <td>
                        <div class="qty-control">
                            <button class="qty-btn" onclick="updateQty('<?php echo $value['product_id']; ?>','decrease')">&#8722;</button>
                            <span class="qty-display" id="qty-<?php echo $value['product_id']; ?>"><?php echo $value["item_quantity"]; ?></span>
                            <button class="qty-btn" onclick="updateQty('<?php echo $value['product_id']; ?>','increase')">&#43;</button>
                        </div>
                    </td>
                    <td id="sub-<?php echo $value['product_id']; ?>">&#8377; <?php echo number_format($subtotal, 2); ?></td>
                    <td>
                        <button class="remove-btn" onclick="removeItem('<?php echo $value['product_id']; ?>')"><i class="fas fa-trash"></i></button>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="4" style="text-align:right;">Grand Total</td>
                    <td id="grand-total">&#8377; <?php echo number_format($total, 2); ?></td>
                    <td></td>
                </tr>
            </tfoot>
        </table>

        <div class="cart-actions">
            <div>
                <a href="Cart.php?action=empty" class="btn-cart btn-danger"><i class="fas fa-trash"></i> Empty Cart</a>
                &nbsp;
                <a href="products.php" class="btn-cart btn-warning"><i class="fas fa-arrow-left"></i> Continue Shopping</a>
            </div>
            <a href="payment.php" class="btn-cart btn-success"><i class="fas fa-credit-card"></i> Check Out</a>
        </div>
    <?php endif; ?>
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

<!-- Cart Modal -->
<div id="cartModal" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.5); z-index:9999; justify-content:center; align-items:center;">
   <div style="background:#fff; padding:3rem; border-radius:0.5rem; text-align:center; max-width:40rem; width:90%; box-shadow:0 1rem 3rem rgba(0,0,0,0.2);">
      <i class="fas fa-shopping-cart" style="font-size:4rem; color:var(--main-color); margin-bottom:1.5rem;"></i>
      <h3 id="cartModalMsg" style="font-size:2rem; color:var(--black); margin-bottom:2rem;">Item added to cart!</h3>
      <div style="display:flex; gap:1rem; justify-content:center; flex-wrap:wrap;">
         <button onclick="window.history.back()" style="padding:1rem 2rem; font-size:1.5rem; background:var(--black); color:#fff; border:none; border-radius:0.3rem; cursor:pointer;">Continue Shopping</button>
         <button onclick="window.location='Cart.php'" style="padding:1rem 2rem; font-size:1.5rem; background:var(--main-color); color:#fff; border:none; border-radius:0.3rem; cursor:pointer;">Go to Cart</button>
      </div>
   </div>
</div>

<script>
function showCartModal(type) {
   var modal = document.getElementById('cartModal');
   var msg = document.getElementById('cartModalMsg');
   msg.textContent = type === 'already' ? 'Product is already in your cart!' : 'Item added to cart!';
   modal.style.display = 'flex';
}
</script>

<script>
function updateQty(id, action) {
    fetch('update_cart.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'id=' + id + '&action=' + action
    })
    .then(r => r.json())
    .then(data => {
        if(data.removed) {
            document.getElementById('row-' + id).remove();
            // If no rows left, reload to show empty state
            if(document.querySelectorAll('tbody tr').length === 0) location.reload();
        } else if(data.qty) {
            document.getElementById('qty-' + id).textContent = data.qty;
            document.getElementById('sub-' + id).textContent = '₹ ' + data.subtotal;
        }
        if(data.grand_total) document.getElementById('grand-total').textContent = '₹ ' + data.grand_total;
    });
}

function removeItem(id) {
    fetch('update_cart.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'id=' + id + '&action=remove'
    }).then(r => r.json()).then(data => {
        if(data.removed) {
            document.getElementById('row-' + id).remove();
            if(document.querySelectorAll('tbody tr').length === 0) location.reload();
        }
        if(data.grand_total) document.getElementById('grand-total').textContent = '₹ ' + data.grand_total;
    });
}
</script>

</body>
</html>
