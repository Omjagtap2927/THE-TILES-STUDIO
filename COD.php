<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "Products_details");
if(!isset($_SESSION['cart'])){
    header("location: Cart.php");
    exit();
}

// Generate order number
$order_number = 'TS' . rand(100000,999999);

// Calculate total and build items
$total = 0;
$cart_items = $_SESSION['cart'];
$items_list = [];
foreach($cart_items as $item){
    $subtotal = $item['item_quantity'] * $item['product_price'];
    $total += $subtotal;
    $items_list[] = $item['item_name'] . ' x' . $item['item_quantity'] . ' ($' . $item['product_price'] . ')';
}
$items_str = implode(', ', $items_list);
$user_id   = isset($_SESSION['id'])       ? intval($_SESSION['id'])   : 0;
$username  = isset($_SESSION['username']) ? $_SESSION['username']     : 'Guest';
$payment_method = isset($_GET['method'])  ? $_GET['method']           : 'COD';
$invoice_filename = 'invoice_' . $order_number . '.pdf';

$stmt = mysqli_prepare($conn, "INSERT INTO orders (order_number, user_id, username, items, total, payment_method, invoice_filename) VALUES (?,?,?,?,?,?,?)");
mysqli_stmt_bind_param($stmt, "sissdss", $order_number, $user_id, $username, $items_str, $total, $payment_method, $invoice_filename);
mysqli_stmt_execute($stmt);

unset($_SESSION["cart"]);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Successful | The Tiles Studio</title>
    <link rel="stylesheet" href="https://unpkg.com/swiper@7/swiper-bundle.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.28/jspdf.plugin.autotable.min.js"></script>
</head>
<body>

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

<br><br><br><br>

<div style="text-align:center; padding:5%;">
    <i class="fas fa-check-circle" style="font-size:80px; color:green;"></i>
    <h1 style="color:green;">Order Placed Successfully!</h1>
    <h2>Thank you for ordering at The Tiles Studio!</h2>
    <h3><strong>Order Number:</strong> <span style="color:#8e44ad;"><?php echo $order_number; ?></span></h3>
    <br>
    <button onclick="downloadInvoice()" class="btn" style="margin-right:1rem;"><i class="fas fa-file-pdf"></i> Download Invoice</button>
    <a href="home.php" class="btn">Go to Home</a>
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

<script>
const orderData = {
    order_number: "<?php echo $order_number; ?>",
    username:     "<?php echo addslashes($username); ?>",
    payment:      "<?php echo $payment_method; ?>",
    date:         "<?php echo date('d M Y, h:i A'); ?>",
    total:        "<?php echo number_format($total, 2); ?>",
    items: <?php
        $js_items = [];
        foreach($cart_items as $item){
            $js_items[] = [
                'name'     => addslashes($item['item_name']),
                'qty'      => $item['item_quantity'],
                'price'    => $item['product_price'],
                'subtotal' => number_format($item['item_quantity'] * $item['product_price'], 2)
            ];
        }
        echo json_encode($js_items);
    ?>
};

function generatePDF(triggerDownload = true) {
    const { jsPDF } = window.jspdf;
    const doc = new jsPDF();

    // Header bar
    doc.setFillColor(142, 68, 173);
    doc.rect(0, 0, 210, 28, 'F');
    doc.setTextColor(255, 255, 255);
    doc.setFontSize(20);
    doc.setFont('helvetica', 'bold');
    doc.text('The Tiles Studio', 14, 13);
    doc.setFontSize(10);
    doc.setFont('helvetica', 'normal');
    doc.text('Plot No.C 1/1-B, Akkalkot Road MIDC, Solapur - 413006', 14, 22);

    // Invoice title
    doc.setTextColor(0, 0, 0);
    doc.setFontSize(16);
    doc.setFont('helvetica', 'bold');
    doc.text('INVOICE', 14, 42);

    // Order info
    doc.setFontSize(10);
    doc.setFont('helvetica', 'normal');
    doc.text('Order Number : ' + orderData.order_number, 14, 52);
    doc.text('Customer     : ' + orderData.username,     14, 59);
    doc.text('Date         : ' + orderData.date,         14, 66);
    doc.text('Payment      : ' + orderData.payment,      14, 73);

    // Items table
    const tableRows = orderData.items.map(item => [
        item.name,
        item.qty,
        '$ ' + parseFloat(item.price).toFixed(2),
        '$ ' + item.subtotal
    ]);

    doc.autoTable({
        startY: 82,
        head: [['Product', 'Qty', 'Unit Price', 'Subtotal']],
        body: tableRows,
        headStyles: { fillColor: [142, 68, 173], textColor: 255, fontStyle: 'bold' },
        alternateRowStyles: { fillColor: [245, 240, 250] },
        styles: { fontSize: 10 },
        columnStyles: { 0: { cellWidth: 80 } }
    });

    // Total
    const finalY = doc.lastAutoTable.finalY + 8;
    doc.setFontSize(12);
    doc.setFont('helvetica', 'bold');
    doc.setTextColor(142, 68, 173);
    doc.text('Total Amount: $ ' + orderData.total, 14, finalY);

    // Footer
    doc.setFontSize(9);
    doc.setFont('helvetica', 'italic');
    doc.setTextColor(150, 150, 150);
    doc.text('Thank you for shopping with The Tiles Studio!', 14, finalY + 12);
    doc.text('Contact: +91-8669212719 | omjagtap2991@gmail.com', 14, finalY + 18);

    const pdfBase64 = doc.output('datauristring');

    // Send to server first, then trigger download
    return fetch('save_invoice.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ filename: '<?php echo $invoice_filename; ?>', data: pdfBase64 }),
        keepalive: true
    }).then(function() {
        if (triggerDownload) doc.save('<?php echo $invoice_filename; ?>');
    });
}

// Auto-save on page load (no download prompt)
window.onload = function() { generatePDF(false); };

function downloadInvoice() { generatePDF(true); }
</script>

</body>
</html>
