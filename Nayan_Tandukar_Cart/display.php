<?php
session_start();
require_once("connection.php");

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
    <title>Album Details</title>
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .main-container {
            display: flex;
            justify-content: space-between;
            margin-top: 30px;
        }
        .product-display {
            flex: 0.7;
            padding: 30px;
            background-color: #f0e6d6; /* Light brownish white */
            border-radius: 8px;
            box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
        }
        .related-products {
            flex: 0.3;
            margin-left: 20px;
        }
        .related-product {
            background-color: #f0e6d6; /* Light brownish white */
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 20px;
            box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
        }
        .product-image {
            max-width: 100%;
            max-height: 350px;
            object-fit: cover;
            margin-bottom: 20px;
        }
        .related-product img {
            max-width: 100%;
            height: 150px;
            object-fit: cover;
            border-radius: 8px;
        }
        .stock-indicator {
            font-weight: bold;
        }
        .product-title {
            font-size: 1.8rem;
            font-weight: bold;
            margin-bottom: 15px;
        }
        .related-products h4 {
            margin-bottom: 15px;
            font-weight: bold;
        }
        @media (max-width: 768px) {
            .main-container {
                flex-direction: column;
            }
            .related-products {
                margin-left: 0;
                margin-top: 20px;
            }
        }
    </style>
</head>
<body>
    <?php include("unavbar.php"); ?>

    <div class="container">
        <div class="main-container">
            <!-- Product Details -->
            <div class="product-display">
                <img src="uploads/<?php echo htmlspecialchars($product['image']); ?>" alt="Product Image" class="product-image">
                <h2 class="product-title"><?php echo htmlspecialchars($product['name']); ?></h2>
                <p><?php echo htmlspecialchars($product['description']); ?></p>
                <p><strong>Price: NRs.<?php echo number_format($product['price'], 2); ?></strong></p>
                <p class="stock-indicator" style="color: <?php 
                    echo ($product['stock'] > 10) ? 'green' : ($product['stock'] > 3 ? 'orange' : 'red'); ?>">
                    Stock: <?php echo htmlspecialchars($product['stock']); ?>
                </p>
                <form method="post">
                    <input type="number" name="quantity" value="1" min="1" max="<?php echo $product['stock']; ?>" class="form-control w-25 mb-3">
                    <button type="submit" name="add_to_wishlist" class="btn btn-primary mb-2">Add to Wishlist</button>
                    <button type="submit" name="add_to_cart" class="btn btn-success mb-2">Add to Cart</button>
                </form>
            </div>

            <!-- Related Products -->
            <div class="related-products">
                <h4>Related Albums</h4>
                <?php foreach ($related_products as $related): ?>
                    <div class="related-product">
                        <img src="uploads/<?php echo htmlspecialchars($related['image']); ?>" alt="Related Product Image">
                        <h5 class="mt-2"><?php echo htmlspecialchars($related['name']); ?></h5>
                        <p><strong>Price: NRs.<?php echo number_format($related['price'], 2); ?></strong></p>
                        <a href="display.php?product_id=<?php echo $related['product_id']; ?>" class="btn btn-info btn-sm">View Details</a>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</body>
</html>
