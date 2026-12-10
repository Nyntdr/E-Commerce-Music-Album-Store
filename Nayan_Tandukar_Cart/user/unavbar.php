<nav class="navbar navbar-expand-lg navbar-light store-navbar sticky-top" id="navbar">
    <div class="container-fluid px-4 px-lg-5">
        <a class="navbar-brand" href="user_dashboard.php">
            <span class="brand-icon" aria-hidden="true">&#9835;</span>
            <span>N:Album Store</span>
        </a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <!-- Search Bar -->
            <form class="form-inline ml-lg-4 mr-auto navbar-search-form" id="search-form" onsubmit="return false;">
                <input class="form-control" type="search" placeholder="Search albums or artists..." aria-label="Search" name="query" id="search-input" autocomplete="off">
                <div class="dropdown-menu w-100" id="search-results" style="max-height: 260px; overflow-y: auto;"></div>
            </form>
            <ul class="navbar-nav ml-auto align-items-lg-center">
                <li class="nav-item"><a class="nav-link" href="user_dashboard.php">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="wishlist.php">Wishlist</a></li>
                <li class="nav-item"><a class="nav-link" href="cart.php">Cart</a></li>
                <li class="nav-item"><a class="nav-link" href="uorders.php">Orders</a></li>
                <li class="nav-item"><a class="nav-link text-danger" href="../logout.php">Logout</a></li>
            </ul>
        </div>
    </div>
</nav>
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

                        const img = document.createElement('img');
                        img.src = '../uploads/' + item.image;
                        img.alt = item.name;
                        img.style.width = '34px';
                        img.style.height = '34px';
                        img.style.objectFit = 'cover';
                        img.style.borderRadius = '6px';
                        img.style.marginRight = '10px';

                        const text = document.createElement('span');
                        text.textContent = item.name;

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
