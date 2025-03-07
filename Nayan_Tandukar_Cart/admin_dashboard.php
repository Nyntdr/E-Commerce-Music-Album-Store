<?php
session_start();

// Check if the user is logged in and is the admin
if (!isset($_SESSION['user_email']) || $_SESSION['user_email'] !== 'nayantandukar@gmail.com') {
    echo "<script>alert('Unauthorized access! Redirecting to login.'); window.location.href='login.php';</script>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            background-color: #f9f9f9;
        }
        .dashboard-header {
            background-color: #007bff;
            color: white;
            padding: 20px;
            text-align: center;
        }
        .dashboard-section {
            margin-top: 30px;
            padding: 20px;
            background-color: white;
            border-radius: 8px;
            box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
        }
        .dashboard-section h2 {
            margin-bottom: 20px;
            color: #333;
        }
        .dashboard-buttons .btn {
            margin: 10px 15px 10px 0;
            padding: 10px 20px;
            font-size: 16px;
        }
    </style>
</head>
<body>
    <!-- Include Navbar -->
    <?php include("anavbar.php"); ?>

    <!-- Dashboard Header -->
    <div class="dashboard-header">
        <h1>Welcome, Admin <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</h1>
        <p>You have full administrative privileges to manage users and products.</p>
    </div>

    <!-- Main Content -->
    <div class="container mt-5">
        <!-- Products Section -->
        <div class="dashboard-section">
            <h2>Manage Products</h2>
            <p>Manage products in your system from here as well as from the navigation bar.</p>
            <div class="dashboard-buttons">
                <a href="add_product.php" class="btn btn-success">Add Product</a>
                <a href="products.php" class="btn btn-danger">Delete Product</a>
                <a href="products.php" class="btn btn-warning">Update Product</a>
            </div>
        </div>

        <!-- Users Section -->
        <div class="dashboard-section">
            <h2>Manage Users</h2>
            <p>Manage the user accounts for your platform from here or from the navigation bar.:</p>
            <div class="dashboard-buttons">
                <a href="add_user.php" class="btn btn-success">Add User</a>
                <a href="users.php" class="btn btn-danger">Delete User</a>
                <a href="users.php" class="btn btn-warning">Update User</a>
            </div>
        </div>
        
    </div>
    <?php include("footer.php"); ?>
</body>
</html>
