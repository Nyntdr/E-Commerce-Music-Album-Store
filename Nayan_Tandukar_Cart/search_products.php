<?php
include("connection.php");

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
        echo'<p>Related Results Table:</p>';
        echo '<table class="table table-bordered">';
        echo '<thead><tr>
                <th style="width: 5%;">ID</th>
                <th style="width: 15%;">Name</th>
                <th style="width: 30%;">Description</th>
                <th style="width: 10%;">Price</th>
                <th style="width: 10%;">Stock</th>
                <th style="width: 15%;">Image</th>
                <th class="action-column">Actions</th>
              </tr></thead>';
        echo '<tbody>';

        while ($row = $result->fetch_assoc()) {
            echo '<tr>';
            echo '<td>' . $row['product_id'] . '</td>';
            echo '<td>' . htmlspecialchars($row['name']) . '</td>';
            echo '<td>' . htmlspecialchars($row['description']) . '</td>';
            echo '<td>NRs.' . htmlspecialchars(number_format($row['price'], 2)) . '</td>';
            echo '<td>' . htmlspecialchars($row['stock']) . '</td>';
            echo '<td><img src="uploads/' . htmlspecialchars($row['image']) . '" alt="Product Image"></td>';
            echo '<td class="action-column">
                    <a href="update_product.php?id=' . $row['product_id'] . '" class="btn btn-primary btn-sm">Update</a>
                    <a href="delete_product.php?id=' . $row['product_id'] . '" class="btn btn-danger btn-sm">Delete</a>
                  </td>';
            echo '</tr>';
        }

        echo '</tbody>';
        echo '</table>';
    } else {
        echo "<p>No results found.</p>";
    }
}
?>
