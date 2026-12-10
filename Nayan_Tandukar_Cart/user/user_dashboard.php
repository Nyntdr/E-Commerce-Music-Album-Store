<?php
session_start();
require_once("../connection.php");

// Check if user is logged in
if (!isset($_SESSION['user_email'])) {
    die("Please log in to view your dashboard.");
}

$user_email = $_SESSION['user_email'];

// Function to fetch count and recent item from cart or wishlist
function fetchCartOrWishlist($conn, $user_email, $table) {
    $count_query = "SELECT COUNT(*) AS count FROM $table WHERE user_email = ?";
    $recent_query = "SELECT p.product_id, p.name, p.image FROM $table w JOIN products p ON w.product_id = p.product_id WHERE w.user_email = ? ORDER BY w.created_at DESC LIMIT 1";
    
    // Prepare and execute count query
    $stmt = $conn->prepare($count_query);
    $stmt->bind_param("s", $user_email);
    $stmt->execute();
    $count_result = $stmt->get_result();
    $count = $count_result->fetch_assoc()['count'];
    
    // Prepare and execute recent item query
    $stmt = $conn->prepare($recent_query);
    $stmt->bind_param("s", $user_email);
    $stmt->execute();
    $recent_result = $stmt->get_result();
    $recent_item = $recent_result->fetch_assoc();
    
    return ['count' => $count, 'recent_item' => $recent_item];
}

// Fetch data for cart and wishlist
$cart_data = fetchCartOrWishlist($conn, $user_email, 'cart');
$wishlist_data = fetchCartOrWishlist($conn, $user_email, 'wishlist');

// Fetch all products for the available albums section
$products = [];
$product_query = "SELECT product_id, name, description, price, image FROM products ORDER BY created_at DESC";
$product_result = mysqli_query($conn, $product_query);
if ($product_result && mysqli_num_rows($product_result) > 0) {
    while ($row = mysqli_fetch_assoc($product_result)) {
        $products[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — N:Album Store</title>
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../style.css">
    <link rel="stylesheet" href="../udashboard.css">
</head>
<body>
    <?php include("unavbar.php"); ?>

    <div class="page-header-bar">
        <div class="container-fluid px-4 px-lg-5">
            <h1>Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?></h1>
            <p>Browse available music albums and manage your cart and wishlist.</p>
        </div>
    </div>

    <div class="container-fluid px-4 px-lg-5 pb-5">
        <div class="row">
            <div class="col-lg-9 mb-4 mb-lg-0">
                <div class="dashboard-section">
                    <h2>Available Albums</h2>
                    <?php if (!empty($products)): ?>
                        <div class="product-grid">
                            <?php foreach ($products as $product): ?>
                                <article class="album-card">
                                    <div class="album-card-img-wrap">
                                        <img src="../uploads/<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                                    </div>
                                    <div class="album-card-body">
                                        <h5 class="album-card-title"><?php echo htmlspecialchars($product['name']); ?></h5>
                                        <p class="album-card-desc"><?php echo htmlspecialchars($product['description']); ?></p>
                                        <div class="album-card-footer">
                                            <span class="album-price">NRs. <?php echo number_format($product['price'], 2); ?></span>
                                            <a href="display.php?product_id=<?php echo $product['product_id']; ?>" class="btn btn-primary btn-sm">View Details</a>
                                        </div>
                                    </div>
                                </article>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <p class="text-center text-muted mb-0">No products available at the moment.</p>
                    <?php endif; ?>
                </div>
            </div>

            <div class="col-lg-3">
                <div class="dashboard-section">
                    <h2>Quick Overview</h2>

                    <div class="cart-wishlist-card">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="font-weight-bold mb-0">Shopping Cart</h6>
                            <span class="badge badge-primary badge-pill"><?php echo $cart_data['count']; ?> items</span>
                        </div>
                        <?php if ($cart_data['recent_item']): ?>
                            <div class="d-flex align-items-center mt-2">
                                <img src="../uploads/<?php echo htmlspecialchars($cart_data['recent_item']['image']); ?>" alt="Recent Cart Item">
                                <div>
                                    <p class="font-weight-medium mb-0"><?php echo htmlspecialchars($cart_data['recent_item']['name']); ?></p>
                                    <p class="recently-added">Recently added</p>
                                </div>
                            </div>
                        <?php else: ?>
                            <p class="text-muted small mb-0">No recent items in cart.</p>
                        <?php endif; ?>
                        <a href="cart.php" class="btn btn-outline-primary btn-sm btn-block mt-3">Go to Cart</a>
                    </div>

                    <div class="cart-wishlist-card">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="font-weight-bold mb-0">Wishlist</h6>
                            <span class="badge badge-secondary badge-pill"><?php echo $wishlist_data['count']; ?> items</span>
                        </div>
                        <?php if ($wishlist_data['recent_item']): ?>
                            <div class="d-flex align-items-center mt-2">
                                <img src="../uploads/<?php echo htmlspecialchars($wishlist_data['recent_item']['image']); ?>" alt="Recent Wishlist Item">
                                <div>
                                    <p class="font-weight-medium mb-0"><?php echo htmlspecialchars($wishlist_data['recent_item']['name']); ?></p>
                                    <p class="recently-added">Recently added</p>
                                </div>
                            </div>
                        <?php else: ?>
                            <p class="text-muted small mb-0">No recent items in wishlist.</p>
                        <?php endif; ?>
                        <a href="wishlist.php" class="btn btn-outline-secondary btn-sm btn-block mt-3">View Wishlist</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include("../footer.php"); ?>
</body>
</html>
