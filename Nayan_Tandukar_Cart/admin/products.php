<?php
include("../connection.php");
include("anavbar.php");

// Default query to show all products
$sql = "SELECT * FROM products";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products — Admin Dashboard</title>
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <div class="page-header-bar">
        <div class="container d-flex flex-column flex-sm-row justify-content-between align-items-sm-center">
            <div>
                <h2>Available Products</h2>
                <p>Search, update, or remove albums from your store catalog.</p>
            </div>
            <a href="add_product.php" class="btn btn-primary btn-sm mt-3 mt-sm-0">+ Add Product</a>
        </div>
    </div>

    <div class="container pb-5">
        <!-- Search Bar -->
        <form id="searchForm" class="mb-4">
            <input type="text" id="searchInput" name="search" class="form-control" placeholder="Search products by name or description...">
        </form>

        <!-- Div to display search results -->
        <div id="searchResults" class="mb-4"></div>

        <!-- Table for products -->
        <div class="table-card table-responsive">
            <table class="table" id="productTable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Description</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()) : ?>
                    <tr>
                        <td class="font-weight-bold">#<?php echo $row['product_id']; ?></td>
                        <td>
                            <img src="../uploads/<?php echo htmlspecialchars($row['image']); ?>" alt="Product Image" class="table-thumb">
                        </td>
                        <td class="font-weight-medium"><?php echo htmlspecialchars($row['name']); ?></td>
                        <td class="text-muted"><?php echo htmlspecialchars($row['description']); ?></td>
                        <td>NRs. <?php echo htmlspecialchars(number_format($row['price'], 2)); ?></td>
                        <td><?php echo htmlspecialchars($row['stock']); ?></td>
                        <td class="text-right">
                            <a href="update_product.php?id=<?php echo $row['product_id']; ?>" class="btn btn-primary btn-sm">Update</a>
                            <a href="delete_product.php?id=<?php echo $row['product_id']; ?>" class="btn btn-outline-danger btn-sm">Delete</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

    <?php include("../footer.php"); ?>

    <!-- Include jQuery and AJAX script -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        // AJAX request for search
        $('#searchInput').on('keyup', function() {
            var searchQuery = $(this).val();
            
            if (searchQuery.length > 0) {
                $.ajax({
                    url: 'search_products.php',
                    type: 'GET',
                    data: { search: searchQuery },
                    success: function(response) {
                        // Update the results section
                        $('#searchResults').html(response);
                    }
                });
            } else {
                // If search is empty, show all products
                $('#searchResults').html('');
            }
        });
    </script>
</body>
</html>
