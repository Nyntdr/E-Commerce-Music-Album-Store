<?php
include("../connection.php");

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $product_id = $_GET['id'];
    $result = $conn->query("SELECT * FROM products WHERE product_id = $product_id");
    $product = $result->fetch_assoc();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_id = $_POST['product_id'];
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);
    $stock = mysqli_real_escape_string($conn, $_POST['stock']);
    $image = $_FILES['image']['name'];

    // Validate inputs
    if (empty($name) || empty($description) || empty($price) || empty($stock)) {
        echo "<script>alert('All fields are required!'); window.location.href='update_product.php?id=$product_id';</script>";
        exit();
    }

    if (!is_numeric($price) || $price <= 0) {
        echo "<script>alert('Price must be a positive number!'); window.location.href='update_product.php?id=$product_id';</script>";
        exit();
    }

    if (!is_numeric($stock) || $stock < 0) {
        echo "<script>alert('Stock must be a non-negative number!'); window.location.href='update_product.php?id=$product_id';</script>";
        exit();
    }

    $update_query = "UPDATE products SET name = '$name', description = '$description', price = '$price', stock = '$stock'";

    if (!empty($image)) {
        $target_dir = "../uploads/";
        $target_file = $target_dir . basename($image);
        if (!move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
            echo "<script>alert('Failed to upload image!'); window.location.href='update_product.php?id=$product_id';</script>";
            exit();
        }
        $update_query .= ", image = '$image'";
    }

    $update_query .= " WHERE product_id = $product_id";

    if ($conn->query($update_query) === TRUE) {
        echo "<script>alert('Product updated successfully!'); window.location.href='products.php';</script>";
    } else {
        echo "<script>alert('Error: " . $conn->error . "'); window.location.href='update_product.php?id=$product_id';</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Product — Admin</title>
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <?php include("anavbar.php"); ?>
    <div class="container py-4">
        <div class="auth-card" style="max-width: 560px;">
            <h3 class="mb-1">Update Product</h3>
            <p class="text-muted mb-4">Edit album details, pricing, or stock.</p>
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="product_id" value="<?php echo $product['product_id']; ?>">
                <div class="form-group">
                    <label for="name">Product Name</label>
                    <input type="text" class="form-control" id="name" name="name" value="<?php echo htmlspecialchars($product['name']); ?>" required>
                </div>
                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea class="form-control" id="description" name="description" rows="3" required><?php echo htmlspecialchars($product['description']); ?></textarea>
                </div>
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="price">Price (NRs.)</label>
                        <input type="number" class="form-control" id="price" name="price" step="0.01" value="<?php echo $product['price']; ?>" required>
                    </div>
                    <div class="form-group col-md-6">
                        <label for="stock">Stock</label>
                        <input type="number" class="form-control" id="stock" name="stock" value="<?php echo $product['stock']; ?>" required>
                    </div>
                </div>
                <div class="form-group">
                    <label for="image">Product Image (optional)</label>
                    <input type="file" class="form-control-file" id="image" name="image" accept="image/*">
                </div>
                <div class="d-flex justify-content-between mt-4">
                    <a href="products.php" class="btn btn-outline-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary px-4">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
    <?php include("../footer.php"); ?>
</body>

</html>
