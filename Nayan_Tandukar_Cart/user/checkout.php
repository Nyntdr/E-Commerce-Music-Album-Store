<?php
session_start();
require_once("../connection.php");

if (!isset($_SESSION['user_email'])) {
    echo "<script>alert('Please login to proceed with checkout.'); window.location.href = '../login.php';</script>";
    exit;
}

$user_email = $_SESSION['user_email'];
$cart_items = [];
$total_amount = 0;

// Handle specific product checkout or all products
if (isset($_GET['cart_id']) && !empty($_GET['cart_id'])) {
    $cart_id = intval($_GET['cart_id']);
    $query = "
        SELECT c.cart_id, c.quantity, p.product_id, p.name, p.price, p.image 
        FROM cart c 
        JOIN products p ON c.product_id = p.product_id 
        WHERE c.cart_id = ? AND c.user_email = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("is", $cart_id, $user_email);
    $stmt->execute();
    $result = $stmt->get_result();
    $cart_items = $result->fetch_all(MYSQLI_ASSOC);

    if (empty($cart_items)) {
        echo "<script>alert('Item not found or unauthorized access.'); window.location.href = 'cart.php';</script>";
        exit;
    }

    $total_amount = $cart_items[0]['price'] * $cart_items[0]['quantity'];
} elseif (isset($_GET['checkout_all'])) {
    $query = "
        SELECT c.cart_id, c.quantity, p.product_id, p.name, p.price, p.image 
        FROM cart c 
        JOIN products p ON c.product_id = p.product_id 
        WHERE c.user_email = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $user_email);
    $stmt->execute();
    $result = $stmt->get_result();
    $cart_items = $result->fetch_all(MYSQLI_ASSOC);

    foreach ($cart_items as $item) {
        $total_amount += $item['price'] * $item['quantity'];
    }

    if (empty($cart_items)) {
        echo "<script>alert('Your cart is empty.'); window.location.href = 'cart.php';</script>";
        exit;
    }
} else {
    echo "<script>alert('Invalid request.'); window.location.href = 'cart.php';</script>";
    exit;
}

// Save data for payment processing
$_SESSION['checkout_items'] = $cart_items;
$_SESSION['total_amount'] = $total_amount;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout — N:Album Store</title>
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <?php include("unavbar.php"); ?>
    <div class="page-header-bar">
        <div class="container">
            <h2>Checkout</h2>
            <p>Review your order summary and proceed with eSewa payment.</p>
        </div>
    </div>

    <div class="container pb-5">
        <div class="table-card table-responsive mb-4">
            <table class="table">
                <thead>
                    <tr>
                        <th>Album</th>
                        <th>Title</th>
                        <th>Price</th>
                        <th>Qty</th>
                        <th class="text-right">Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($cart_items as $item): ?>
                        <tr>
                            <td><img src="../uploads/<?php echo htmlspecialchars($item['image']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>" class="table-thumb"></td>
                            <td class="font-weight-medium"><?php echo htmlspecialchars($item['name']); ?></td>
                            <td>NRs. <?php echo number_format($item['price'], 2); ?></td>
                            <td><?php echo htmlspecialchars($item['quantity']); ?></td>
                            <td class="text-right font-weight-bold">NRs. <?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="surface-card d-flex flex-column flex-sm-row justify-content-between align-items-sm-center">
            <div>
                <span class="text-muted small d-block">Total Payable</span>
                <span class="h4 font-weight-bold mb-0">NRs. <?php echo number_format($total_amount, 2); ?></span>
            </div>
            <form method="POST" action="../esewa/process_esewa.php" class="mt-3 mt-sm-0 d-flex" style="gap: 0.5rem;">
                <input type="hidden" name="amount" value="<?php echo $total_amount; ?>">
                <a href="cart.php" class="btn btn-outline-secondary">Cancel</a>
                <button type="submit" class="btn btn-success px-4">Confirm &amp; Pay with eSewa</button>
            </form>
        </div>
    </div>
    <?php include("../footer.php"); ?>
</body>
</html>