<?php
include("connection.php");

if (isset($_GET['id']) && isset($_GET['status'])) {
    $order_id = $_GET['id'];
    $new_status = $_GET['status'];

    // Update the order status in the database
    $stmt = $conn->prepare("UPDATE admin_orders SET order_status=? WHERE order_id=?");
    $stmt->bind_param('si', $new_status, $order_id);

    if ($stmt->execute()) {
        header("Location: admin_orders.php");  // Redirect to the admin orders page after update
        exit();
    } else {
        echo "Error updating status: " . $stmt->error;
    }

    $stmt->close();
} else {
    echo "Invalid request.";
}
?>
