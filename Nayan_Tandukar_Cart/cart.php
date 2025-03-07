<?php
session_start();
require_once("connection.php");

$user_email = $_SESSION['user_email'];

// Fetch cart items for the current user
$query = "
    SELECT c.cart_id, c.quantity, p.name, p.price, p.image 
    FROM cart c 
    JOIN products p ON c.product_id = p.product_id 
    WHERE c.user_email = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("s", $user_email);
$stmt->execute();
$result = $stmt->get_result();
$cart_items = $result->fetch_all(MYSQLI_ASSOC);

// Calculate total amount
$total_amount = 0;

// Handle actions: delete, empty cart, checkout
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['delete_cart_id'])) {
        $cart_id = intval($_POST['delete_cart_id']);
        $delete_query = "DELETE FROM cart WHERE cart_id = ?";
        $delete_stmt = $conn->prepare($delete_query);
        $delete_stmt->bind_param("i", $cart_id);
        $delete_stmt->execute();
        echo "<script>alert('Item removed from cart!'); window.location.href = 'cart.php';</script>";
    } elseif (isset($_POST['empty_cart'])) {
        $empty_query = "DELETE FROM cart WHERE user_email = ?";
        $empty_stmt = $conn->prepare($empty_query);
        $empty_stmt->bind_param("s", $user_email);
        $empty_stmt->execute();
        echo "<script>alert('Cart emptied!'); window.location.href = 'cart.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Cart</title>
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include("unavbar.php"); ?>
    <div class="container mt-5">
        <p><b></b>Nayan Tandukar. Roll No 10</b></p>
        <h2>Your Cart</h2>
        <form method="post">
            <button type="submit" name="empty_cart" class="btn btn-danger mb-3">Empty Cart</button>
            <a href="uorders.php" class="btn btn-secondary mb-3">Go to My Orders</a>
        </form>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Total Price</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($cart_items)): ?>
                    <?php foreach ($cart_items as $item): ?>
                        <?php $total_price = $item['price'] * $item['quantity']; ?>
                        <?php $total_amount += $total_price; ?>
                        <tr>
                            <td><img src="uploads/<?php echo htmlspecialchars($item['image']); ?>" width="50"></td>
                            <td><?php echo htmlspecialchars($item['name']); ?></td>
                            <td>NRs.<?php echo number_format($item['price'], 2); ?></td>
                            <td><?php echo htmlspecialchars($item['quantity']); ?></td>
                            <td>NRs.<?php echo number_format($total_price, 2); ?></td>
                            <td>
                                <form method="post" style="display:inline;">
                                    <input type="hidden" name="delete_cart_id" value="<?php echo $item['cart_id']; ?>">
                                    <button type="submit" class="btn btn-danger">Delete</button>
                                </form>
                                <a href="checkout.php?cart_id=<?php echo $item['cart_id']; ?>" class="btn btn-primary">Checkout</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <tr>
                        <td colspan="4" class="text-right"><strong>Total Amount:</strong></td>
                        <td colspan="2"><strong>NRs.<?php echo number_format($total_amount, 2); ?></strong></td>
                    </tr>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="text-center">Your cart is empty.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
        <?php if (!empty($cart_items)): ?>
            <form method="post">
                <a href="checkout.php?checkout_all=1" class="btn btn-primary">Checkout All</a>
            </form>
        <?php endif; ?>
    </div>
    <?php include("footer.php"); ?>
</body>
</html>
