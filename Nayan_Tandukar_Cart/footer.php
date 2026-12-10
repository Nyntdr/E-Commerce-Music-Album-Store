<?php
$inSubdir = in_array(basename(dirname($_SERVER['SCRIPT_NAME'])), ['admin', 'user'], true);
$rootPrefix = $inSubdir ? '../' : '';
?>
<footer id="footer">
    <div class="container-fluid px-4 px-lg-5">
        <div class="row">
            <div class="col-md-5 mb-3 mb-md-0">
                <h6>N:Album Store</h6>
                <p class="mb-0">Curated music albums from your favorite artists. Clean shopping, fast checkout, and secure eSewa payments.</p>
            </div>
            <div class="col-6 col-md-3 mb-3 mb-md-0">
                <h6>Explore</h6>
                <ul>
                    <li><a href="<?php echo $rootPrefix; ?>index.php">Storefront</a></li>
                    <li><a href="<?php echo $rootPrefix; ?>login.php">Login</a></li>
                    <li><a href="<?php echo $rootPrefix; ?>register.php">Create Account</a></li>
                </ul>
            </div>
            <div class="col-6 col-md-4">
                <h6>Customer Area</h6>
                <ul>
                    <li><a href="<?php echo $rootPrefix; ?>user/cart.php">Shopping Cart</a></li>
                    <li><a href="<?php echo $rootPrefix; ?>user/wishlist.php">Wishlist</a></li>
                    <li><a href="<?php echo $rootPrefix; ?>user/uorders.php">Order History</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom d-flex flex-column flex-sm-row justify-content-between align-items-center">
            <span>&copy; 2024 N:Album Store. All rights reserved.</span>
            <span class="mt-2 mt-sm-0">Payments supported via eSewa</span>
        </div>
    </div>
</footer>
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
