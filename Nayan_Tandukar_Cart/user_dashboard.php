<?php
session_start();
require_once("connection.php");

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
    <title>User Dashboard</title>
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="udashboard.css">
</head>
<body>
    <?php include("unavbar.php"); ?>

    <div class="dashboard-header">
        <h1>Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</h1>
        <p>Find the album you want and add it to your cart.</p>
    </div>

    <div class="container-fluid main-content mt-5">
        <div class="row">
            <div class="col-md-8">
                <div class="dashboard-section">
                    <h2>Available Albums</h2>
                    <div class="product-card-container">
                        <?php if (!empty($products)): ?>
                            <?php foreach ($products as $product): ?>
                                <div class="col-md-3">
                                    <div class="card product-card">
                                        <img src="uploads/<?php echo htmlspecialchars($product['image']); ?>" class="card-img-top" alt="Product Image">
                                        <div class="card-body">
                                            <h5 class="card-title"><?php echo htmlspecialchars($product['name']); ?></h5>
                                            <p class="card-text"><?php echo htmlspecialchars($product['description']); ?></p>
                                            <p class="card-price">NRs.<?php echo number_format($product['price'], 2); ?></p>
                                            <div class="more-button">
                                                <a href="display.php?product_id=<?php echo $product['product_id']; ?>">&#x2795; More</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p class="text-center">No products available at the moment.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="dashboard-section">
                    <h2>Cart & Wishlist</h2>

                    <div class="card cart-wishlist-card">
                        <div class="card-body">
                            <h5>No. of Items in Cart: <?php echo $cart_data['count']; ?> </h5>
                            <?php if ($cart_data['recent_item']): ?>
                                <div class="d-flex align-items-center">
                                    <img src="uploads/<?php echo htmlspecialchars($cart_data['recent_item']['image']); ?>" alt="Recent Cart Item" class="img-fluid">
                                    <div>
                                        <p class="card-text"><?php echo htmlspecialchars($cart_data['recent_item']['name']); ?></p>
                                        <p class="recently-added">Recently added</p>
                                    </div>
                                </div>
                            <?php else: ?>
                                <p>No recent items in cart.</p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="card cart-wishlist-card">
                        <div class="card-body">
                            <h5>No. of Items in Wishlist: <?php echo $wishlist_data['count']; ?> </h5>
                            <?php if ($wishlist_data['recent_item']): ?>
                                <div class="d-flex align-items-center">
                                    <img src="uploads/<?php echo htmlspecialchars($wishlist_data['recent_item']['image']); ?>" alt="Recent Wishlist Item" class="img-fluid">
                                    <div>
                                        <p class="card-text"><?php echo htmlspecialchars($wishlist_data['recent_item']['name']); ?></p>
                                        <p class="recently-added">Recently added</p>
                                    </div>
                                </div>
                            <?php else: ?>
                                <p>No recent items in wishlist.</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include("footer.php"); ?>
</body>
</html>
