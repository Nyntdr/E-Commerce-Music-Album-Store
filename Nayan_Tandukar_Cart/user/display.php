<?php
session_start();
require_once("../connection.php");

if (!isset($_GET['product_id'])) {
    echo "<script>alert('Invalid product! Redirecting to dashboard.'); window.location.href='dashboard.php';</script>";
    exit();
}

$product_id = intval($_GET['product_id']);

// Fetch product details
$query = "SELECT * FROM products WHERE product_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();
$product = $result->fetch_assoc();

if (!$product) {
    echo "<script>alert('Product not found! Redirecting to dashboard.'); window.location.href='dashboard.php';</script>";
    exit();
}

// Handle adding to wishlist
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_wishlist'])) {
    $user_email = $_SESSION['user_email'];
    $insert_query = "INSERT INTO wishlist (user_email, product_id) VALUES (?, ?)";
    $stmt = $conn->prepare($insert_query);
    $stmt->bind_param("si", $user_email, $product_id);
    $stmt->execute();
    echo "<script>alert('Album added to wishlist!'); window.location.href='display.php?product_id=$product_id';</script>";
}

// Handle adding to cart
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
    $user_email = $_SESSION['user_email'];
    $quantity = intval($_POST['quantity']);
    $insert_query = "INSERT INTO cart (user_email, product_id, quantity) VALUES (?, ?, ?)";
    $stmt->prepare($insert_query);
    $stmt->bind_param("sii", $user_email, $product_id, $quantity);
    $stmt->execute();
    echo "<script>alert('Album added to cart!'); window.location.href='display.php?product_id=$product_id';</script>";
}

// Fetch related products
$related_query = "SELECT * FROM products WHERE product_id != ? ORDER BY RAND() LIMIT 3";
$related_stmt = $conn->prepare($related_query);
$related_stmt->bind_param("i", $product_id);
$related_stmt->execute();
$related_result = $related_stmt->get_result();
$related_products = $related_result->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($product['name']); ?> — N:Album Store</title>
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../style.css">
    <link rel="stylesheet" href="../udashboard.css">
</head>
<body>
    <?php include("unavbar.php"); ?>

    <div class="container py-5">
        <div class="mb-3">
            <a href="user_dashboard.php" class="text-muted small">&larr; Back to Albums</a>
        </div>

        <div class="product-detail-card mb-5">
            <div class="row align-items-center">
                <div class="col-md-5 mb-4 mb-md-0">
                    <img src="../uploads/<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" class="product-detail-img">
                </div>
                <div class="col-md-7 pl-md-4">
                    <h1 class="h2 font-weight-bold mb-2"><?php echo htmlspecialchars($product['name']); ?></h1>
                    <p class="text-muted mb-3"><?php echo htmlspecialchars($product['description']); ?></p>
                    <div class="d-flex align-items-center mb-3" style="gap: 1rem;">
                        <span class="h4 font-weight-bold text-primary mb-0">NRs. <?php echo number_format($product['price'], 2); ?></span>
                        <?php
                        $stockBg = ($product['stock'] > 10) ? '#f0fdf4; color: #15803d;' : (($product['stock'] > 3) ? '#fff7ed; color: #c2410c;' : '#fef2f2; color: #b91c1c;');
                        ?>
                        <span class="stock-pill" style="background: <?php echo $stockBg; ?>">
                            In Stock: <?php echo htmlspecialchars($product['stock']); ?>
                        </span>
                    </div>

                    <form method="post" class="mt-4">
                        <div class="form-group" style="max-width: 140px;">
                            <label for="quantity" class="small font-weight-bold text-muted">Quantity</label>
                            <input type="number" id="quantity" name="quantity" value="1" min="1" max="<?php echo $product['stock']; ?>" class="form-control">
                        </div>
                        <div class="d-flex flex-wrap" style="gap: 0.75rem;">
                            <button type="submit" name="add_to_cart" class="btn btn-primary px-4">Add to Cart</button>
                            <button type="submit" name="add_to_wishlist" class="btn btn-outline-secondary px-4">Add to Wishlist</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div>
            <h4 class="font-weight-bold mb-4">Related Albums</h4>
            <div class="product-grid">
                <?php foreach ($related_products as $related): ?>
                    <article class="album-card">
                        <div class="album-card-img-wrap">
                            <img src="../uploads/<?php echo htmlspecialchars($related['image']); ?>" alt="<?php echo htmlspecialchars($related['name']); ?>">
                        </div>
                        <div class="album-card-body">
                            <h5 class="album-card-title"><?php echo htmlspecialchars($related['name']); ?></h5>
                            <div class="album-card-footer">
                                <span class="album-price">NRs. <?php echo number_format($related['price'], 2); ?></span>
                                <a href="display.php?product_id=<?php echo $related['product_id']; ?>" class="btn btn-outline-primary btn-sm">View Details</a>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
    <?php include("../footer.php"); ?>
</body>
</html>
