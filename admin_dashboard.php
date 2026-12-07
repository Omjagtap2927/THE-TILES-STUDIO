<?php
session_start();

if(!isset($_SESSION["admin_loggedin"]) || $_SESSION["admin_loggedin"] !== true){
    header("location: admin_login.php");
    exit;
}

require_once "config.php";

// Delete user
if(isset($_GET["delete_user"])){
    $id = intval($_GET["delete_user"]);
    mysqli_query($link, "DELETE FROM users WHERE id = $id");
    header("location: admin_dashboard.php");
    exit;
}

// Fetch all users
$users = mysqli_query($link, "SELECT id, username, password FROM users");

// Fetch all products
$con = mysqli_connect("localhost", "root", "", "Products_details");
$products_result = mysqli_query($con, "SELECT * FROM image");

// Fetch all orders
$orders_result = mysqli_query($con, "SELECT * FROM orders ORDER BY order_date DESC");

// Fetch feedback entries from the feedback database
$feedback_connection = mysqli_connect("localhost", "root", "", "feedback_db");
$feedback_result = false;
$feedback_error = "";
if(!$feedback_connection){
    $feedback_error = "Feedback database connection failed: " . mysqli_connect_error();
} else {
    $feedback_result = mysqli_query($feedback_connection, "SELECT fname, lname, mailid, country, subject FROM feedback_form");
    if(!$feedback_result){
        $feedback_error = "Could not load feedback: " . mysqli_error($feedback_connection);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | The Tiles Studio</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }

        /* Header */
        .admin-header {
            background-color: #1a1a2e;
            color: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: fixed;
            top: 0; left: 0; right: 0;
            z-index: 100;
        }
        .admin-header .logo { font-size: 20px; font-weight: bold; }
        .admin-header .logo span { color: #e94560; }
        .admin-header .admin-info { font-size: 14px; color: #ccc; }

        /* Sidebar */
        .sidebar {
            width: 220px;
            background-color: #16213e;
            height: calc(100vh - 60px);
            position: fixed;
            top: 60px; left: 0;
            padding-top: 20px;
        }
        .sidebar a {
            color: #ccc;
            display: block;
            padding: 14px 25px;
            text-decoration: none;
            font-size: 15px;
            border-left: 3px solid transparent;
        }
        .sidebar a:hover { background-color: #0f3460; color: white; border-left: 3px solid #e94560; }
        .sidebar a.active { background-color: #0f3460; color: white; border-left: 3px solid #e94560; }
        .sidebar a i { margin-right: 10px; width: 18px; }
        .tab-panel[hidden] { display: none; }

        /* Main */
        .main {
            margin-left: 220px;
            margin-top: 60px;
            padding: 30px;
            background-color: #f0f2f5;
            min-height: calc(100vh - 60px);
        }
        .main h2 { margin-bottom: 20px; color: #1a1a2e; }

        /* Stats */
        .stats { display: flex; gap: 20px; margin-bottom: 30px; }
        .stat-card {
            flex: 1;
            background: white;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .stat-card .icon { font-size: 36px; }
        .stat-card .info h3 { font-size: 28px; margin: 0; }
        .stat-card .info p { margin: 0; color: #888; font-size: 13px; }
        .stat-card.blue .icon { color: #4361ee; }
        .stat-card.green .icon { color: #2ec4b6; }
        .stat-card.orange .icon { color: #f4a261; }

        /* Tables */
        .section-card {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            margin-bottom: 30px;
            overflow: hidden;
        }
        .section-card .section-header {
            background-color: #1a1a2e;
            color: white;
            padding: 14px 20px;
            font-size: 16px;
        }
        .section-card .section-body { padding: 20px; overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; font-size: 14px; }
        th { background-color: #f0f2f5; padding: 10px 14px; text-align: left; color: #555; }
        td { padding: 10px 14px; border-bottom: 1px solid #eee; color: #333; }
        tr:last-child td { border-bottom: none; }
        tr:hover td { background-color: #f9f9f9; }
        .btn-delete {
            background-color: #e94560;
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 13px;
            text-decoration: none;
        }
        .btn-delete:hover { background-color: #c0392b; color: white; }

        /* Footer */
        .admin-footer {
            margin-left: 220px;
            background-color: #1a1a2e;
            color: #aaa;
            text-align: center;
            padding: 15px;
            font-size: 13px;
        }
        .admin-footer span { color: #e94560; }
    </style>
</head>
<body>

<!-- Admin Header -->
<div class="admin-header">
    <div class="logo">The Tiles Studio <span>Admin</span></div>
    <div class="admin-info"><i class="fas fa-user-shield"></i> Logged in as: <strong><?php echo htmlspecialchars($_SESSION["admin_username"]); ?></strong></div>
</div>

<!-- Sidebar -->
<div class="sidebar">
    <a href="#dashboard" data-tab="dashboard" class="active"><i class="fas fa-chart-line"></i> Dashboard</a>
    <a href="#users" data-tab="users"><i class="fas fa-users"></i> Users</a>
    <a href="#products" data-tab="products"><i class="fas fa-th-large"></i> Products</a>
    <a href="#orders" data-tab="orders"><i class="fas fa-shopping-bag"></i> Orders</a>
    <a href="#feedback" data-tab="feedback"><i class="fas fa-comment-dots"></i> Feedback</a>
    <a href="admin_logout.php" onclick="return confirm('Logout?')"><i class="fas fa-sign-out-alt"></i> Logout</a>
</div>

<!-- Main Content -->
<div class="main">
    <div id="dashboard" class="tab-panel">
        <h2>Dashboard</h2>

        <!-- Stats -->
        <div class="stats">
            <div class="stat-card blue">
                <div class="icon"><i class="fas fa-users"></i></div>
                <div class="info">
                    <h3><?php echo mysqli_num_rows($users); mysqli_data_seek($users, 0); ?></h3>
                    <p>Registered Users</p>
                </div>
            </div>
            <div class="stat-card green">
                <div class="icon"><i class="fas fa-th-large"></i></div>
                <div class="info">
                    <h3><?php echo $products_result ? mysqli_num_rows($products_result) : 0; if($products_result) mysqli_data_seek($products_result, 0); ?></h3>
                    <p>Total Products</p>
                </div>
            </div>
            <div class="stat-card" style="background:white;">
                <div class="icon" style="color:#e94560;"><i class="fas fa-shopping-bag"></i></div>
                <div class="info">
                    <h3><?php echo $orders_result ? mysqli_num_rows($orders_result) : 0; if($orders_result) mysqli_data_seek($orders_result, 0); ?></h3>
                    <p>Total Orders</p>
                </div>
            </div>
            <div class="stat-card orange">
                <div class="icon"><i class="fas fa-comment-dots"></i></div>
                <div class="info">
                    <h3><?php if($feedback_result){ echo mysqli_num_rows($feedback_result); mysqli_data_seek($feedback_result, 0); } else { echo "—"; } ?></h3>
                    <p>Feedback Entries</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Users Table -->
    <div id="users" class="tab-panel" hidden>
      <div class="section-card">
        <div class="section-header"><i class="fas fa-users"></i> Registered Users</div>
        <div class="section-body">
            <table>
                <thead>
                    <tr><th>#</th><th>Username</th><th>Password (Hashed)</th><th>Action</th></tr>
                </thead>
                <tbody>
                    <?php while($user = mysqli_fetch_assoc($users)): ?>
                    <tr>
                        <td><?php echo $user["id"]; ?></td>
                        <td><?php echo htmlspecialchars($user["username"]); ?></td>
                        <td style="font-size:12px; word-break:break-all;"><?php echo htmlspecialchars($user["password"]); ?></td>
                        <td>
                            <a class="btn-delete" href="admin_dashboard.php?delete_user=<?php echo $user["id"]; ?>"
                               onclick="return confirm('Delete this user?')">
                               <i class="fas fa-trash"></i> Delete
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
      </div>
    </div>

    <!-- Orders Table -->
    <div id="orders" class="tab-panel" hidden>
      <div class="section-card">
        <div class="section-header"><i class="fas fa-shopping-bag"></i> Orders</div>
        <div class="section-body">
            <?php if($orders_result && mysqli_num_rows($orders_result) > 0): ?>
            <table>
                <thead>
                    <tr><th>#</th><th>Order Number</th><th>Username</th><th>Items</th><th>Total</th><th>Payment</th><th>Date</th><th>Invoice</th></tr>
                </thead>
                <tbody>
                    <?php while($order = mysqli_fetch_assoc($orders_result)): ?>
                    <tr>
                        <td><?php echo $order['id']; ?></td>
                        <td><?php echo htmlspecialchars($order['order_number']); ?></td>
                        <td><?php echo htmlspecialchars($order['username']); ?></td>
                        <td style="font-size:12px;"><?php echo htmlspecialchars($order['items']); ?></td>
                        <td>$<?php echo number_format($order['total'], 2); ?></td>
                        <td><?php echo htmlspecialchars($order['payment_method']); ?></td>
                        <td><?php echo $order['order_date']; ?></td>
                        <td>
                            <?php if(!empty($order['invoice_filename'])): ?>
                                <a class="btn-delete" style="background:#4361ee;" href="invoices/<?php echo htmlspecialchars($order['invoice_filename']); ?>" target="_blank"><i class="fas fa-file-pdf"></i> View</a>
                            <?php else: ?>
                                <span style="color:#aaa;">N/A</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
            <?php else: ?>
                <p style="color:#888;">No orders yet.</p>
            <?php endif; ?>
        </div>
      </div>
    </div>

    <!-- Products Table -->
    <div id="products" class="tab-panel" hidden>
      <div class="section-card">
        <div class="section-header"><i class="fas fa-th-large"></i> Products</div>
        <div class="section-body">
            <?php if($products_result && mysqli_num_rows($products_result) > 0): ?>
            <table>
                <thead>
                    <tr><th>#</th><th>Image</th><th>Name</th><th>Price</th><th>Action</th></tr>
                </thead>
                <tbody>
                    <?php while($product = mysqli_fetch_assoc($products_result)): ?>
                    <tr>
                        <td><?php echo $product['id']; ?></td>
                        <td><img src="<?php echo htmlspecialchars($product['image']); ?>" style="width:60px; height:60px; object-fit:cover; border-radius:4px;"></td>
                        <td><?php echo htmlspecialchars($product['pname']); ?></td>
                        <td>$<?php echo htmlspecialchars($product['price']); ?></td>
                        <td>
                            <a class="btn-delete" href="admin_delete_product.php?id=<?php echo $product['id']; ?>"
                               onclick="return confirm('Delete this product?')">
                               <i class="fas fa-trash"></i> Delete
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
            <?php else: ?>
                <p style="color:#888;">No products found.</p>
            <?php endif; ?>
        </div>
      </div>
    </div>

    <!-- Feedback Table -->
    <div id="feedback" class="tab-panel" hidden>
      <div class="section-card">
        <div class="section-header"><i class="fas fa-comment-dots"></i> Feedback</div>
        <div class="section-body">
          <?php if($feedback_error !== ""): ?>
            <p style="color:#c0392b;"><?php echo htmlspecialchars($feedback_error, ENT_QUOTES, "UTF-8"); ?></p>
          <?php elseif($feedback_result && mysqli_num_rows($feedback_result) > 0): ?>
            <table>
              <thead>
                <tr><th>#</th><th>Submitted By</th><th>Email</th><th>Country</th><th>Feedback</th><th>PDF</th></tr>
              </thead>
              <tbody>
                <?php $feedback_number = 1; while($feedback = mysqli_fetch_assoc($feedback_result)): ?>
                  <?php $submitted_by = trim($feedback["fname"] . " " . $feedback["lname"]); ?>
                  <tr>
                    <td><?php echo $feedback_number; ?></td>
                    <td><?php echo htmlspecialchars($submitted_by !== "" ? $submitted_by : "Not provided", ENT_QUOTES, "UTF-8"); ?></td>
                    <td><?php echo htmlspecialchars($feedback["mailid"], ENT_QUOTES, "UTF-8"); ?></td>
                    <td><?php echo htmlspecialchars($feedback["country"], ENT_QUOTES, "UTF-8"); ?></td>
                    <td><?php echo nl2br(htmlspecialchars($feedback["subject"], ENT_QUOTES, "UTF-8")); ?></td>
                    <td>
                      <button
                        type="button"
                        class="btn-delete btn-feedback-pdf"
                        data-feedback-number="<?php echo $feedback_number; ?>"
                        data-name="<?php echo htmlspecialchars($submitted_by, ENT_QUOTES, "UTF-8"); ?>"
                        data-email="<?php echo htmlspecialchars($feedback["mailid"], ENT_QUOTES, "UTF-8"); ?>"
                        data-country="<?php echo htmlspecialchars($feedback["country"], ENT_QUOTES, "UTF-8"); ?>"
                        data-message="<?php echo htmlspecialchars($feedback["subject"], ENT_QUOTES, "UTF-8"); ?>">
                        <i class="fas fa-file-pdf"></i> Download PDF
                      </button>
                    </td>
                  </tr>
                  <?php $feedback_number++; ?>
                <?php endwhile; ?>
              </tbody>
            </table>
          <?php else: ?>
            <p style="color:#888;">No feedback submitted yet.</p>
          <?php endif; ?>
        </div>
      </div>
    </div>
</div>

<!-- Admin Footer -->
<div class="admin-footer">
    &copy; <?php echo date("Y"); ?> <span>The Tiles Studio</span> — Admin Panel. All rights reserved.
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script>
    const tabIds = ["dashboard", "users", "products", "orders", "feedback"];

    function activateTabFromHash() {
        const requestedTab = window.location.hash.substring(1);
        const activeTab = tabIds.includes(requestedTab) ? requestedTab : "dashboard";

        document.querySelectorAll(".tab-panel").forEach(function(panel) {
            panel.hidden = panel.id !== activeTab;
        });

        document.querySelectorAll(".sidebar a[data-tab]").forEach(function(link) {
            const isActive = link.dataset.tab === activeTab;
            link.classList.toggle("active", isActive);
            if (isActive) {
                link.setAttribute("aria-current", "page");
            } else {
                link.removeAttribute("aria-current");
            }
        });
    }

    window.addEventListener("hashchange", activateTabFromHash);
    activateTabFromHash();

    document.addEventListener("click", function(event) {
        const button = event.target.closest(".btn-feedback-pdf");
        if (!button) {
            return;
        }

        if (!window.jspdf || !window.jspdf.jsPDF) {
            alert("The PDF generator could not be loaded. Please try again.");
            return;
        }

        const documentPdf = new window.jspdf.jsPDF();
        const left = 15;
        const lineHeight = 7;
        const pageBottom = 280;
        let y = 20;

        documentPdf.setFontSize(16);
        documentPdf.text("The Tiles Studio - Feedback", left, y);
        y += 12;
        documentPdf.setFontSize(11);

        const fields = [
            ["Entry", button.dataset.feedbackNumber],
            ["Submitted by", button.dataset.name || "Not provided"],
            ["Email", button.dataset.email || "Not provided"],
            ["Country", button.dataset.country || "Not provided"],
            ["Feedback", button.dataset.message || "Not provided"]
        ];

        fields.forEach(function(field) {
            if (y > pageBottom) {
                documentPdf.addPage();
                y = 20;
            }

            documentPdf.setFont("helvetica", "bold");
            documentPdf.text(field[0] + ":", left, y);
            y += lineHeight;
            documentPdf.setFont("helvetica", "normal");

            const lines = documentPdf.splitTextToSize(field[1], 180);
            lines.forEach(function(line) {
                if (y > pageBottom) {
                    documentPdf.addPage();
                    y = 20;
                }
                documentPdf.text(line, left, y);
                y += lineHeight;
            });
            y += 3;
        });

        documentPdf.save("feedback-" + button.dataset.feedbackNumber + ".pdf");
    });
</script>

</body>
</html>
