<?php
session_start();
require_once("connection.php");

if (!isset($_SESSION['user_email'])) {
    echo "<script>alert('You need to log in to view your wishlist.'); window.location.href='login.php';</script>";
    exit();
}

$user_email = $_SESSION['user_email'];

// Fetch wishlist items with cart check
$query = "SELECT w.wishlist_id, p.product_id, p.name, p.description, p.price, p.image, 
                 EXISTS(SELECT 1 FROM cart WHERE cart.user_email = ? AND cart.product_id = p.product_id) AS in_cart
          FROM wishlist w
          JOIN products p ON w.product_id = p.product_id
          WHERE w.user_email = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("ss", $user_email, $user_email);
$stmt->execute();
$result = $stmt->get_result();
$wishlist_items = $result->fetch_all(MYSQLI_ASSOC);

// Handle removal from wishlist
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['remove_wishlist_id'])) {
    $wishlist_id = intval($_POST['remove_wishlist_id']);
    $delete_query = "DELETE FROM wishlist WHERE wishlist_id = ?";
    $delete_stmt = $conn->prepare($delete_query);
    $delete_stmt->bind_param("i", $wishlist_id);
    $delete_stmt->execute();
    echo "<script>alert('Item removed from wishlist.'); window.location.href='wishlist.php';</script>";
}

// Handle adding to cart
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart_product_id'])) {
    $product_id = intval($_POST['add_to_cart_product_id']);
    $insert_query = "INSERT INTO cart (user_email, product_id, quantity) VALUES (?, ?, 1)";
    $insert_stmt = $conn->prepare($insert_query);
    $insert_stmt->bind_param("si", $user_email, $product_id);
    $insert_stmt->execute();
    echo "<script>alert('Item added to cart.'); window.location.href='wishlist.php';</script>";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wishlist</title>
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            background-color: #f9f9f9;
        }
        .wishlist-header {
            background-color: #007bff;
            color: white;
            padding: 20px;
            text-align: center;
        }
        .wishlist-section {
            margin-top: 30px;
            padding: 20px;
            background-color: white;
            border-radius: 8px;
            box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
        }
        .wishlist-item {
            margin-bottom: 20px;
            border-radius: 8px;
            box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
        }
        .wishlist-item img {
            max-height: 100px;
            object-fit: cover;
            margin-right: 15px;
        }
        .wishlist-item-details {
            display: flex;
            align-items: center;
        }
    </style>
</head>
<body>
    <?php include("unavbar.php"); ?>
        <p><b>Name: Nayan Tandukar Roll No:10</b></p>
    <div class="wishlist-header">
        <h1>Your Wishlist</h1>
        <p>Albums you want to save for later.</p>
    </div>

    <div class="container mt-5">
        <div class="wishlist-section">
            <?php if (!empty($wishlist_items)): ?>
                <?php foreach ($wishlist_items as $item): ?>
                    <div class="row wishlist-item p-3">
                        <div class="col-md-2">
                            <img src="uploads/<?php echo htmlspecialchars($item['image']); ?>" alt="Album Image" class="img-fluid">
                        </div>
                        <div class="col-md-6">
                            <h5><?php echo htmlspecialchars($item['name']); ?></h5>
                            <p><?php echo htmlspecialchars($item['description']); ?></p>
                            <p><strong>Price: NRs.<?php echo number_format($item['price'], 2); ?></strong></p>
                        </div>
                        <div class="col-md-4 text-right">
                            <form method="post" style="display: inline;">
                                <input type="hidden" name="remove_wishlist_id" value="<?php echo $item['wishlist_id']; ?>">
                                <button type="submit" class="btn btn-danger btn-sm">Remove</button>
                            </form>
                            <?php if ($item['in_cart']): ?>
                                <button class="btn btn-secondary btn-sm" disabled>Already in Cart</button>
                            <?php else: ?>
                                <form method="post" style="display: inline;">
                                    <input type="hidden" name="add_to_cart_product_id" value="<?php echo $item['product_id']; ?>">
                                    <button type="submit" class="btn btn-success btn-sm">Add to Cart</button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="text-center">Your wishlist is empty.</p>
            <?php endif; ?>
        </div>
    </div>
    <?php include("footer.php"); ?>
</body>
</html>
