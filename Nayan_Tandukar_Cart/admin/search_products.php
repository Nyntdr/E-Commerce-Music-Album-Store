<?php
include("../connection.php");

if (isset($_GET['search'])) {
    $search_query = $_GET['search'];
    $search_query = htmlspecialchars($search_query); // Prevent XSS

    // Modify the SQL query to filter products
    $sql = "SELECT * FROM products WHERE name LIKE ? OR description LIKE ?";
    $stmt = $conn->prepare($sql);
    $search_term = "%" . $search_query . "%";
    $stmt->bind_param("ss", $search_term, $search_term);
    $stmt->execute();
    $result = $stmt->get_result();

    // Check if there are any results
    if ($result->num_rows > 0) {
        echo '<p class="text-muted small mb-2">Matching Results:</p>';
        echo '<div class="table-card table-responsive"><table class="table">';
        echo '<thead><tr>
                <th>ID</th>
                <th>Image</th>
                <th>Name</th>
                <th>Description</th>
                <th>Price</th>
                <th>Stock</th>
                <th class="text-right">Actions</th>
              </tr></thead>';
        echo '<tbody>';

        while ($row = $result->fetch_assoc()) {
            echo '<tr>';
            echo '<td class="font-weight-bold">#' . $row['product_id'] . '</td>';
            echo '<td><img src="../uploads/' . htmlspecialchars($row['image']) . '" alt="Product Image" class="table-thumb"></td>';
            echo '<td class="font-weight-medium">' . htmlspecialchars($row['name']) . '</td>';
            echo '<td class="text-muted">' . htmlspecialchars($row['description']) . '</td>';
            echo '<td>NRs. ' . htmlspecialchars(number_format($row['price'], 2)) . '</td>';
            echo '<td>' . htmlspecialchars($row['stock']) . '</td>';
            echo '<td class="text-right">
                    <a href="update_product.php?id=' . $row['product_id'] . '" class="btn btn-primary btn-sm">Update</a>
                    <a href="delete_product.php?id=' . $row['product_id'] . '" class="btn btn-outline-danger btn-sm">Delete</a>
                  </td>';
            echo '</tr>';
        }

        echo '</tbody>';
        echo '</table></div>';
    } else {
        echo '<p class="text-muted">No results found.</p>';
    }
}
?>
