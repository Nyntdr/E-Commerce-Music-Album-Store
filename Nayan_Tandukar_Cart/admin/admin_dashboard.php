<?php
session_start();

// Check if the user is logged in and is the admin
if (!isset($_SESSION['user_email']) || $_SESSION['user_email'] !== 'nayantandukar@gmail.com') {
    echo "<script>alert('Unauthorized access! Redirecting to login.'); window.location.href='../login.php';</script>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard — N:Album Store</title>
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <?php include("anavbar.php"); ?>

    <div class="page-header-bar">
        <div class="container">
            <h1>Welcome, Admin <?php echo htmlspecialchars($_SESSION['user_name']); ?></h1>
            <p>Manage music albums, customer accounts, and orders from one place.</p>
        </div>
    </div>

    <div class="container pb-5">
        <div class="row">
            <div class="col-md-6 mb-4">
                <div class="surface-card h-100 d-flex flex-column justify-content-between">
                    <div>
                        <h4 class="font-weight-bold mb-2">Manage Products</h4>
                        <p class="text-muted">Add new music albums, update pricing and stock, or remove listings.</p>
                    </div>
                    <div class="d-flex flex-wrap mt-3" style="gap: 0.5rem;">
                        <a href="add_product.php" class="btn btn-primary">Add Product</a>
                        <a href="products.php" class="btn btn-outline-secondary">View All Products</a>
                    </div>
                </div>
            </div>

            <div class="col-md-6 mb-4">
                <div class="surface-card h-100 d-flex flex-column justify-content-between">
                    <div>
                        <h4 class="font-weight-bold mb-2">Manage Users</h4>
                        <p class="text-muted">Create, edit, or remove registered customer accounts.</p>
                    </div>
                    <div class="d-flex flex-wrap mt-3" style="gap: 0.5rem;">
                        <a href="add_user.php" class="btn btn-primary">Add User</a>
                        <a href="users.php" class="btn btn-outline-secondary">View All Users</a>
                    </div>
                </div>
            </div>

            <div class="col-12">
                <div class="surface-card d-flex flex-column flex-sm-row justify-content-between align-items-sm-center">
                    <div>
                        <h4 class="font-weight-bold mb-1">Orders &amp; Transactions</h4>
                        <p class="text-muted mb-0">Review all customer orders and eSewa payment statuses.</p>
                    </div>
                    <a href="orders.php" class="btn btn-outline-primary mt-3 mt-sm-0">View Orders</a>
                </div>
            </div>
        </div>
    </div>
    <?php include("../footer.php"); ?>
</body>
</html>
