<?php
session_start();
require_once("connection.php");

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
    <title>Your Orders</title>
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
        .table th, .table td {
            text-align: left;
            vertical-align: middle;
        }
        .btn-blue {
            background-color: #007bff;
            color: white;
        }
        .btn-green {
            background-color: #28a745;
            color: white;
        }
        .btn-orange {
            background-color: #fd7e14;
            color: white;
        }
        .btn-red {
            background-color: #dc3545;
            color: white;
        }
        .btn-yellow {
            background-color: #ffc107;
            color: white;
        }
    </style>
</head>
<body>
    <?php include("unavbar.php"); ?>

    <div class="container mt-5">
        <h2>Your Orders</h2>
        <table class="table table-bordered mt-4">
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Product</th>
                    <th>Quantity</th>
                    <th>Price</th>
                    <th>Status</th>
                    <th>Transaction Reference</th>
                    <th>Transaction Amount</th>
                    <th>Transaction Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result->num_rows > 0): ?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['order_id']); ?></td>
                            <td><?php echo htmlspecialchars($row['product_name']); ?></td>
                            <td><?php echo htmlspecialchars($row['quantity']); ?></td>
                            <td>$<?php echo number_format($row['price'], 2); ?></td>
                            <td>
                                <?php 
                                $status = htmlspecialchars($row['order_status']);
                                $status_class = '';
                                switch ($status) {
                                    case 'Pending':
                                        $status_class = 'btn-blue';
                                        break;
                                    case 'Processing':
                                        $status_class = 'btn-orange';
                                        break;
                                    case 'Shipped':
                                        $status_class = 'btn-yellow';
                                        break;
                                    case 'Delivered':
                                        $status_class = 'btn-green';
                                        break;
                                    case 'Cancelled':
                                        $status_class = 'btn-red';
                                        break;
                                }
                                ?>
                                <span class="btn <?php echo $status_class; ?>"><?php echo $status; ?></span>
                            </td>
                            <td><?php echo htmlspecialchars($row['transaction_reference_id']); ?></td>
                            <td>$<?php echo number_format($row['transaction_amount'], 2); ?></td>
                            <td><?php echo htmlspecialchars($row['transaction_status']); ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="8" class="text-center">No orders found</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <?php include("footer.php"); ?>
</body>
</html>
