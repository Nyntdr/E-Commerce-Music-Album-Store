<nav class="navbar navbar-expand-lg navbar-light bg-light" id="navbar">
    <a class="navbar-brand" href="user_dashboard.php">N:Album Store</a>
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ml-auto">
            <li class="nav-item"><a class="nav-link" href="user_dashboard.php">Home</a></li>
            <li class="nav-item"><a class="nav-link" href="wishlist.php">My Wishlist</a></li>
            <li class="nav-item"><a class="nav-link" href="cart.php">My Cart</a></li>
            <li class="nav-item"><a class="nav-link" href="uorders.php">My Orders</a></li>
            <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
        </ul>
        <!-- Search Bar -->
        <form class="form-inline ml-3 position-relative" id="search-form">
            <input class="form-control mr-sm-2" type="search" placeholder="Search for Album" aria-label="Search" name="query" id="search-input" autocomplete="off">
            <div class="dropdown-menu w-100" id="search-results" style="max-height: 200px; overflow-y: auto;"></div>
        </form>
    </div>
</nav>
<style>
    /* Custom width for search bar */
    #search-input {
        width: 400px; /* Adjust this value as needed */
    }
</style>
<script>
   document.getElementById('search-input').addEventListener('input', function() {
    const query = this.value.trim();
    const dropdown = document.getElementById('search-results');
    if (query.length > 1) {
        fetch('search_suggestions.php?query=' + encodeURIComponent(query))
            .then(response => response.json())
            .then(data => {
                dropdown.innerHTML = '';
                if (data.length > 0) {
                    data.forEach(item => {
                        const link = document.createElement('a');
                        link.classList.add('dropdown-item');
                        link.href = 'display.php?product_id=' + item.product_id;

                        // Create image element
                        const img = document.createElement('img');
                        img.src = 'uploads/' + item.image;  // Assuming images are stored in 'uploads/' folder
                        img.alt = item.name;
                        img.style.width = '30px';  // Set a fixed width for images
                        img.style.height = '30px';  // Set a fixed height for images
                        img.style.marginRight = '10px';  // Space between image and text

                        // Create text element
                        const text = document.createElement('span');
                        text.textContent = item.name;

                        // Append image and text to the link
                        link.appendChild(img);
                        link.appendChild(text);

                        dropdown.appendChild(link);
                    });
                    dropdown.classList.add('show');
                } else {
                    dropdown.classList.remove('show');
                }
            });
    } else {
        dropdown.classList.remove('show');
    }
});

document.addEventListener('click', function(event) {
    if (!event.target.closest('#search-form')) {
        document.getElementById('search-results').classList.remove('show');
    }
});

</script>
