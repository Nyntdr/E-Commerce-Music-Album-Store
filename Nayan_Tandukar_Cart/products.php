<?php
include("connection.php");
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
    <title>Products</title>
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
        .table th, .table td {
            text-align: center; /* Center-align text */
            vertical-align: middle; /* Vertically center content */
        }
        .table th {
            width: 10%; /* Default width for all columns */
        }
        .table td img {
            max-width: 100px; /* Ensure images fit properly */
            height: auto;
        }
        .action-column {
            width: 12%; /* Fixed width for the Actions column */
        }
        .btn {
            margin: 2px; /* Space between buttons */
        }
        /* Search bar styling */
        .search-bar {
            margin-bottom: 20px;
        }
        .search-result {
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <h2>Available Products</h2>

        <!-- Search Bar -->
        <form id="searchForm" class="search-bar">
            <input type="text" id="searchInput" name="search" class="form-control" placeholder="Search products by name or description">
        </form>

        <!-- Div to display search results -->
        <div id="searchResults" class="search-result"></div>

        <!-- Table for products -->
        <table class="table table-bordered" id="productTable">
            <thead>
                <tr>
                    <th style="width: 5%;">ID</th>
                    <th style="width: 15%;">Name</th>
                    <th style="width: 30%;">Description</th>
                    <th style="width: 10%;">Price</th>
                    <th style="width: 10%;">Stock</th>
                    <th style="width: 15%;">Image</th>
                    <th class="action-column">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()) : ?>
                <tr>
                    <td><?php echo $row['product_id']; ?></td>
                    <td><?php echo htmlspecialchars($row['name']); ?></td>
                    <td><?php echo htmlspecialchars($row['description']); ?></td>
                    <td>NRs.<?php echo htmlspecialchars(number_format($row['price'], 2)); ?></td>
                    <td><?php echo htmlspecialchars($row['stock']); ?></td>
                    <td>
                        <img src="uploads/<?php echo htmlspecialchars($row['image']); ?>" alt="Product Image">
                    </td>
                    <td class="action-column">
                        <a href="update_product.php?id=<?php echo $row['product_id']; ?>" class="btn btn-primary btn-sm">Update</a>
                        <a href="delete_product.php?id=<?php echo $row['product_id']; ?>" class="btn btn-danger btn-sm">Delete</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <?php include("footer.php"); ?>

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
