<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>N Album Store</title>
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    
    <style>
        body {
            background-color: #ffffff; /* White background */
        }
        .dashboard-header {
            background-color: #007bff; /* Blue header */
            color: white;
            padding: 20px;
            text-align: center;
            margin-bottom: 30px;
        }
        .product-card-container {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-around;
        gap: 20px;
    }
    .product-card {
        width: 18rem;
        background-color: #f5e6da; /* Brown interior */
        border: 1px solid #ddd;
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        display: flex;
        flex-direction: column;
        justify-content: space-between; /* Align elements uniformly */
    }
    .product-card img {
        width: 100%;
        height: 200px;
        object-fit: cover;
    }
    .product-card .card-body {
        padding: 15px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        align-items: center;
    }
    .product-card .card-title {
        font-size: 1.2rem;
        color: #333;
        margin-bottom: 0.5rem;
    }
    .product-card .card-text {
        color: #555;
        margin-bottom: 0.5rem;
    }
    .product-card .card-price {
        font-weight: bold;
        color: #333;
        margin-bottom: 1rem;
    }
    .product-card .btn-primary {
        background-color: #007bff;
        border-color: #007bff;
        color: white;
        font-weight: bold;
    }
    .product-card .btn-primary:hover {
        background-color: #0056b3;
        border-color: #0056b3;
    }
    </style>
</head>
<body>
    <?php
    include("navbar.php");
    require_once("connection.php");
    ?>
    <div class="dashboard-header">
        <h1>Welcome to the Online Album Store</h1>
        <p>Find your favorite artist music albums here!</p>
    </div>

    <div class="container mt-4">
        <div class="product-card-container">
            <?php
            // Fetch the first 5 products from the database
            $query = "SELECT name, description AS artist, price, image FROM products LIMIT 5";
            $result = $conn->query($query);

            if ($result && $result->num_rows > 0) {
                while ($album = $result->fetch_assoc()) {
                    echo '
                    <div class="product-card">
                        <img src="uploads/' . htmlspecialchars($album["image"]) . '" alt="' . htmlspecialchars($album["name"]) . '">
                        <div class="card-body">
                            <h5 class="card-title">' . htmlspecialchars($album["name"]) . '</h5>
                            <p class="card-text">' . htmlspecialchars($album["artist"]) . '</p>
                            <p class="card-price">NRs. ' . number_format($album["price"], 2) . '</p>
                            <a href="login.php" class="btn btn-primary">Login to Add to Cart</a>
                        </div>
                    </div>';
                }
            } else {
                echo '<p class="text-center">No products available at the moment.</p>';
            }
            ?>
        </div>
    </div>

    <?php include("footer.php"); ?>
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
