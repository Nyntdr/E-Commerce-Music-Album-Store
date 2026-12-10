<?php
session_start();
require_once("../connection.php");

$user_email = $_SESSION['user_email'];  // Ensure the user is logged in

// Fetch orders for the current user from admin_orders and related transaction details
$query = "
    SELECT o.order_id, o.total_amount, o.order_status, 
           t.reference_id AS transaction_reference_id, 
           t.amount AS transaction_amount, t.status AS transaction_status, 
           o.created_at, 
           p.name AS product_name, 
           uo.quantity AS product_quantity, 
           uo.price AS product_price
    FROM admin_orders o
    LEFT JOIN user_orders uo ON o.order_id = uo.order_id
    LEFT JOIN products p ON uo.product_id = p.product_id
    LEFT JOIN transactions t ON o.transaction_id = t.id
    WHERE o.user_email = '$user_email'
";

$result = $conn->query($query);

// Check if query failed
if (!$result) {
    die("Query failed: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Orders — N:Album Store</title>
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <?php include("unavbar.php"); ?>

    <div class="page-header-bar">
        <div class="container">
            <h2>Your Orders</h2>
            <p>Track your album orders and eSewa transaction statuses.</p>
        </div>
    </div>

    <div class="container pb-5">
        <div class="table-card table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Product</th>
                        <th>Quantity</th>
                        <th>Price</th>
                        <th>Status</th>
                        <th>Transaction Ref</th>
                        <th>Transaction Amount</th>
                        <th>Payment Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result->num_rows > 0): ?>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td class="font-weight-bold">#<?php echo htmlspecialchars($row['order_id']); ?></td>
                                <td><?php echo htmlspecialchars($row['product_name'] ?? '—'); ?></td>
                                <td><?php echo htmlspecialchars($row['product_quantity'] ?? 0); ?></td>
                                <td>NRs. <?php echo number_format((float)($row['product_price'] ?? 0), 2); ?></td>
                                <td>
                                    <?php 
                                    $status = htmlspecialchars($row['order_status']);
                                    $status_class = 'status-' . strtolower($status);
                                    ?>
                                    <span class="status-badge <?php echo $status_class; ?>"><?php echo $status; ?></span>
                                </td>
                                <td><code><?php echo htmlspecialchars($row['transaction_reference_id'] ?? '—'); ?></code></td>
                                <td>NRs. <?php echo number_format((float)($row['transaction_amount'] ?? 0), 2); ?></td>
                                <td><?php echo htmlspecialchars($row['transaction_status'] ?? '—'); ?></td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" class="text-center py-5 text-muted">No orders found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <?php include("../footer.php"); ?>
</body>
</html>
