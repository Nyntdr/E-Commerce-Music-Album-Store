<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>N:Album Store — Curated Music Albums</title>
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php
    include("navbar.php");
    require_once("connection.php");
    ?>

    <section class="hero-banner text-center">
        <div class="container-fluid px-4 px-lg-5">
            <h1>Discover Your Favorite Music Albums</h1>
            <p>Browse our curated collection of vinyl, CDs, and digital releases from top artists.</p>
            <div class="mt-4">
                <a href="register.php" class="btn btn-primary mr-2">Get Started</a>
                <a href="login.php" class="btn btn-outline-light">Sign In</a>
            </div>
        </div>
    </section>

    <main class="container-fluid px-4 px-lg-5 py-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="h4 font-weight-bold mb-1">All Albums</h2>
                <p class="text-muted mb-0">Handpicked releases currently in stock</p>
            </div>
            <a href="login.php" class="btn btn-outline-primary btn-sm">Sign in to Shop</a>
        </div>

        <div class="product-grid">
            <?php
            // Fetch all products from the database
            $query = "SELECT name, description AS artist, price, image FROM products ORDER BY created_at DESC";
            $result = $conn->query($query);

            if ($result && $result->num_rows > 0) {
                while ($album = $result->fetch_assoc()) {
                    echo '
                    <article class="album-card">
                        <div class="album-card-img-wrap">
                            <img src="uploads/' . htmlspecialchars($album["image"]) . '" alt="' . htmlspecialchars($album["name"]) . '">
                        </div>
                        <div class="album-card-body">
                            <h5 class="album-card-title">' . htmlspecialchars($album["name"]) . '</h5>
                            <p class="album-card-desc">' . htmlspecialchars($album["artist"]) . '</p>
                            <div class="album-card-footer">
                                <span class="album-price">NRs. ' . number_format($album["price"], 2) . '</span>
                                <a href="login.php" class="btn btn-primary btn-sm">Add to Cart</a>
                            </div>
                        </div>
                    </article>';
                }
            } else {
                echo '<div class="surface-card text-center text-muted w-100">No products available at the moment.</div>';
            }
            ?>
        </div>
    </main>

    <?php include("footer.php"); ?>
</body>
</html>
