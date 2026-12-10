<?php
include("../connection.php");
include("anavbar.php");

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize inputs
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);
    $stock = mysqli_real_escape_string($conn, $_POST['stock']);
    $image = $_FILES['image']['name'];
    
    // Validate inputs
    if (empty($name) || empty($description) || empty($price) || empty($stock) || empty($image)) {
        echo "<script>alert('All fields are required!'); window.location.href='add_product.php';</script>";
        exit();
    }

    if (!is_numeric($price) || $price <= 0) {
        echo "<script>alert('Price must be a positive number!'); window.location.href='add_product.php';</script>";
        exit();
    }

    if (!is_numeric($stock) || $stock < 0) {
        echo "<script>alert('Stock must be a non-negative number!'); window.location.href='add_product.php';</script>";
        exit();
    }

    // Check for file upload errors
    if ($_FILES['image']['error'] !== UPLOAD_ERR_OK) {
        echo "<script>alert('File upload error: " . $_FILES['image']['error'] . "'); window.location.href='add_product.php';</script>";
        exit();
    }

    // Validate file MIME type
    $mime_type = mime_content_type($_FILES['image']['tmp_name']);
    $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
    if (!in_array($mime_type, $allowed_types)) {
        echo "<script>alert('Invalid file type! Only JPG, PNG, and GIF are allowed.'); window.location.href='add_product.php';</script>";
        exit();
    }

    // Ensure the uploads directory exists
    $target_dir = "../uploads/";
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0755, true);
    }

    // Set the target file path
    $target_file = $target_dir . basename($image);

    // Move uploaded file to the server
    if (!move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
        echo "<script>alert('Failed to upload image!'); window.location.href='add_product.php';</script>";
        exit();
    }

    // Insert product data into the database
    $sql = "INSERT INTO products (name, description, price, stock, image) 
            VALUES ('$name', '$description', '$price', '$stock', '$image')";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Product added successfully!'); window.location.href='products.php';</script>";
    } else {
        echo "<script>alert('Error: " . $conn->error . "'); window.location.href='add_product.php';</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product — Admin</title>
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <div class="container py-4">
        <div class="auth-card" style="max-width: 560px;">
            <h3 class="mb-1">Add Product</h3>
            <p class="text-muted mb-4">Create a new music album listing.</p>
            <form method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="name">Product Name</label>
                    <input type="text" class="form-control" id="name" name="name" required>
                </div>
                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea class="form-control" id="description" name="description" rows="3" required></textarea>
                </div>
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="price">Price (NRs.)</label>
                        <input type="number" class="form-control" id="price" name="price" step="0.01" required>
                    </div>
                    <div class="form-group col-md-6">
                        <label for="stock">Stock</label>
                        <input type="number" class="form-control" id="stock" name="stock" required>
                    </div>
                </div>
                <div class="form-group">
                    <label for="image">Product Image</label>
                    <input type="file" class="form-control-file" id="image" name="image" accept="image/*" required>
                </div>
                <div class="d-flex justify-content-between mt-4">
                    <a href="products.php" class="btn btn-outline-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary px-4">Add Product</button>
                </div>
            </form>
        </div>
    </div>
    <?php include("../footer.php"); ?>
</body>
</html>
