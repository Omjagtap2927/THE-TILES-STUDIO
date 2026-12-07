<?php
session_start();
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: login.php");
    exit();
}
$conn = mysqli_connect("localhost","root","","Products_details");
$username = $_SESSION["username"];
$result = mysqli_query($conn, "SELECT * FROM orders WHERE username='".mysqli_real_escape_string($conn,$username)."' ORDER BY order_date DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders | The Tiles Studio</title>
    <link rel="stylesheet" href="https://unpkg.com/swiper@7/swiper-bundle.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <style>
        .orders-section { padding: 5rem 10%; }
        .orders-section h2 { font-size: 3rem; text-align: center; margin-bottom: 0.5rem; color: var(--black); }
        .orders-section .subtitle { text-align:center; font-size:1.5rem; color:var(--light-black); margin-bottom:3rem; }

        .orders-table { width:100%; border-collapse:collapse; font-size:1.5rem; box-shadow:0 0.2rem 1rem rgba(0,0,0,0.08); }
        .orders-table thead tr { background:var(--black); color:var(--white); }
        .orders-table th { padding:1.4rem 1.6rem; text-align:center; font-weight:600; letter-spacing:0.05rem; }
        .orders-table tbody tr { border-bottom:0.1rem solid #e8e8e8; transition:background .2s; }
        .orders-table tbody tr:last-child { border-bottom:none; }
        .orders-table tbody tr:hover { background:#faf7fd; }
        .orders-table td { padding:1.3rem 1.6rem; text-align:center; color:var(--black); vertical-align:middle; }

        .badge { display:inline-block; padding:0.4rem 1rem; border-radius:2rem; font-size:1.2rem; font-weight:600; }
        .badge-cod    { background:#fff3cd; color:#856404; }
        .badge-online { background:#d1e7dd; color:#0f5132; }

        .btn-invoice { display:inline-block; padding:0.6rem 1.4rem; font-size:1.3rem; background:var(--main-color); color:#fff; border-radius:0.3rem; text-decoration:none; transition:.2s; }
        .btn-invoice:hover { background:var(--black); color:#fff; }
        .btn-invoice-na { font-size:1.3rem; color:#aaa; }

        .empty-orders { text-align:center; padding:6rem 2rem; }
        .empty-orders i { font-size:8rem; color:#ccc; }
        .empty-orders h3 { font-size:2.5rem; color:#999; margin:2rem 0 1rem; }
        .empty-orders p { font-size:1.6rem; color:#bbb; margin-bottom:2rem; }

        .summary-bar { display:flex; gap:2rem; margin-bottom:3rem; flex-wrap:wrap; }
        .summary-card { flex:1; min-width:18rem; background:#fff; border:var(--border); box-shadow:var(--box-shadow); padding:2rem; text-align:center; border-radius:0.3rem; }
        .summary-card i { font-size:3rem; color:var(--main-color); margin-bottom:1rem; }
        .summary-card h3 { font-size:2.5rem; color:var(--black); margin-bottom:0.3rem; }
        .summary-card p { font-size:1.4rem; color:var(--light-black); }
    </style>
</head>
<body>

<section class="header">
    <img src="images/logo6.png">
    <nav class="navbar">
        <a href="home.php">home</a>
        <a href="about.php">about</a>
        <a href="products.php">Products</a>
        <a href="Cart.php">Cart</a>
        <a href="my_orders.php">My Orders</a>
        <?php if(isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true): ?>
            <a href="logout.php">Logout</a>
        <?php else: ?>
            <a href="login.php">Login</a>
        <?php endif; ?>
    </nav>
    <div id="menu-btn" class="fas fa-bars"></div>
</section>

<div class="orders-section">
    <h2><i class="fas fa-receipt"></i> My Orders</h2>
    <p class="subtitle">Welcome, <strong><?php echo htmlspecialchars($username); ?></strong> — here is your complete order history.</p>

    <?php
    $orders = [];
    if($result) while($row = mysqli_fetch_assoc($result)) $orders[] = $row;
    $total_spent = array_sum(array_column($orders, 'total'));
    ?>

    <?php if(empty($orders)): ?>
        <div class="empty-orders">
            <i class="fas fa-receipt"></i>
            <h3>No orders yet!</h3>
            <p>You haven't placed any orders. Start shopping now.</p>
            <a href="products.php" class="btn">Shop Now</a>
        </div>
    <?php else: ?>

        <!-- Summary Cards -->
        <div class="summary-bar">
            <div class="summary-card">
                <i class="fas fa-shopping-bag"></i>
                <h3><?php echo count($orders); ?></h3>
                <p>Total Orders</p>
            </div>
            <div class="summary-card">
                <i class="fas fa-rupee-sign"></i>
                <h3>&#8377; <?php echo number_format($total_spent, 2); ?></h3>
                <p>Total Spent</p>
            </div>
            <div class="summary-card">
                <i class="fas fa-calendar-check"></i>
                <h3><?php echo date('d M Y', strtotime($orders[0]['order_date'])); ?></h3>
                <p>Last Order Date</p>
            </div>
        </div>

        <!-- Orders Table -->
        <table class="orders-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Order Number</th>
                    <th>Items</th>
                    <th>Total</th>
                    <th>Payment</th>
                    <th>Date</th>
                    <th>Invoice</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($orders as $i => $order): ?>
                <tr>
                    <td><?php echo $i + 1; ?></td>
                    <td><strong><?php echo htmlspecialchars($order['order_number']); ?></strong></td>
                    <td style="text-align:left; font-size:1.3rem;"><?php echo htmlspecialchars($order['items']); ?></td>
                    <td><strong>&#8377; <?php echo number_format($order['total'], 2); ?></strong></td>
                    <td>
                        <span class="badge <?php echo strtolower($order['payment_method']) === 'cod' ? 'badge-cod' : 'badge-online'; ?>">
                            <?php echo htmlspecialchars($order['payment_method']); ?>
                        </span>
                    </td>
                    <td><?php echo date('d M Y, h:i A', strtotime($order['order_date'])); ?></td>
                    <td>
                        <?php if(!empty($order['invoice_filename'])): ?>
                            <a class="btn-invoice" href="invoices/<?php echo htmlspecialchars($order['invoice_filename']); ?>" target="_blank">
                                <i class="fas fa-file-pdf"></i> Download
                            </a>
                        <?php else: ?>
                            <span class="btn-invoice-na"><i class="fas fa-clock"></i> Pending</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

    <?php endif; ?>
</div>

<section class="footer">
    <div class="box-container">
        <div class="box"><h3>quick links</h3><a href="home.php"><i class="fas fa-angle-right"></i> home</a><a href="about.php"><i class="fas fa-angle-right"></i> about</a><a href="products.php"><i class="fas fa-angle-right"></i> products</a></div>
        <div class="box"><h3>extra links</h3><a href="feedback.php"><i class="fas fa-angle-right"></i> Feedback</a><a href="img.php"><i class="fas fa-angle-right"></i> Images</a><a href="location.php"><i class="fas fa-map"></i> Google Map Location</a></div>
        <div class="box"><h3>contact info</h3><a href="#"><i class="fas fa-phone"></i> +91-8669212719</a><a href="#"><i class="fas fa-phone"></i> +91-9822217705</a><a href="#"><i class="fas fa-envelope"></i> omjagtap2991@gmail.com</a></div>
        <div class="box"><h3>follow us</h3><a href="http://www.facebook.com/Tile-Studio-Solapur-143028776306069/"><i class="fab fa-facebook-f"></i> facebook</a><a href="#"><i class="fab fa-twitter"></i> twitter</a><a href="http://instagram.com/tile_studio_solapur?igshid=YmMyMTA2M2Y"><i class="fab fa-instagram"></i> instagram</a></div>
    </div>
    <div class="credit">created by <span>Mr. Omkar & Miss. Rutuja</span> | all rights reserved!</div>
</section>

<script src="https://unpkg.com/swiper@7/swiper-bundle.min.js"></script>
<script src="js/script.js"></script>
</body>
</html>
