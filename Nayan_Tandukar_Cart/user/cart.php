<?php
session_start();
require_once("../connection.php");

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
    <title>Your Cart — N:Album Store</title>
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <?php include("unavbar.php"); ?>
    <div class="page-header-bar">
        <div class="container d-flex flex-column flex-md-row justify-content-between align-items-md-center">
            <div>
                <h2>Shopping Cart</h2>
                <p>Review your selected albums before proceeding to checkout.</p>
            </div>
            <form method="post" class="mt-3 mt-md-0 d-flex" style="gap: 0.5rem;">
                <a href="uorders.php" class="btn btn-outline-secondary btn-sm">My Orders</a>
                <button type="submit" name="empty_cart" class="btn btn-outline-danger btn-sm">Empty Cart</button>
            </form>
        </div>
    </div>

    <div class="container pb-5">
        <div class="table-card table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Album</th>
                        <th>Title</th>
                        <th>Price</th>
                        <th>Qty</th>
                        <th>Subtotal</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($cart_items)): ?>
                        <?php foreach ($cart_items as $item): ?>
                            <?php $total_price = $item['price'] * $item['quantity']; ?>
                            <?php $total_amount += $total_price; ?>
                            <tr>
                                <td><img src="../uploads/<?php echo htmlspecialchars($item['image']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>" class="table-thumb"></td>
                                <td class="font-weight-medium"><?php echo htmlspecialchars($item['name']); ?></td>
                                <td>NRs. <?php echo number_format($item['price'], 2); ?></td>
                                <td><?php echo htmlspecialchars($item['quantity']); ?></td>
                                <td class="font-weight-bold">NRs. <?php echo number_format($total_price, 2); ?></td>
                                <td class="text-right">
                                    <a href="checkout.php?cart_id=<?php echo $item['cart_id']; ?>" class="btn btn-primary btn-sm">Checkout</a>
                                    <form method="post" style="display:inline;">
                                        <input type="hidden" name="delete_cart_id" value="<?php echo $item['cart_id']; ?>">
                                        <button type="submit" class="btn btn-outline-danger btn-sm">Remove</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">Your cart is empty. <a href="user_dashboard.php">Browse albums</a></td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <?php if (!empty($cart_items)): ?>
            <div class="surface-card mt-4 d-flex flex-column flex-sm-row justify-content-between align-items-sm-center">
                <div>
                    <span class="text-muted small d-block">Total Amount</span>
                    <span class="h4 font-weight-bold mb-0">NRs. <?php echo number_format($total_amount, 2); ?></span>
                </div>
                <a href="checkout.php?checkout_all=1" class="btn btn-primary px-4 mt-3 mt-sm-0">Checkout All Items</a>
            </div>
        <?php endif; ?>
    </div>
    <?php include("../footer.php"); ?>
</body>
</html>
