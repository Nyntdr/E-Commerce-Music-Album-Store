<?php
session_start();
require_once("../connection.php");

// Fetch all orders from the admin_orders table with associated transaction reference details
$query = "
    SELECT o.order_id, o.user_email, o.total_amount, o.order_status, 
           t.reference_id AS transaction_reference_id, 
           t.amount AS transaction_amount, t.status AS transaction_status, 
           o.created_at 
    FROM admin_orders o
    LEFT JOIN transactions t ON o.transaction_id = t.id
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
    <title>Orders — Admin Dashboard</title>
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <?php include("anavbar.php"); ?>

    <div class="page-header-bar">
        <div class="container">
            <h2>All Orders</h2>
            <p>Monitor customer orders and eSewa payment statuses.</p>
        </div>
    </div>

    <div class="container pb-5">
        <div class="table-card table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>User Email</th>
                        <th>Total Amount</th>
                        <th>Order Status</th>
                        <th>Transaction Ref</th>
                        <th>Transaction Amount</th>
                        <th>Payment Status</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result->num_rows > 0): ?>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td class="font-weight-bold">#<?php echo htmlspecialchars($row['order_id']); ?></td>
                                <td><?php echo htmlspecialchars($row['user_email']); ?></td>
                                <td>NRs. <?php echo number_format((float)$row['total_amount'], 2); ?></td>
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
                                <td class="text-right">
                                    <a href="update_order.php?id=<?php echo $row['order_id']; ?>" class="btn btn-primary btn-sm">Update</a>
                                    <a href="delete_order.php?id=<?php echo $row['order_id']; ?>" class="btn btn-outline-danger btn-sm">Delete</a>
                                </td>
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
