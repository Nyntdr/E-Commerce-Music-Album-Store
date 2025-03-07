<?php
require_once("connection.php");

$query = isset($_GET['query']) ? $_GET['query'] : '';

// Prepare the search query
$search_query = "SELECT product_id, name, image FROM products WHERE name LIKE ? LIMIT 5";
$stmt = $conn->prepare($search_query);
$search_term = "%" . $query . "%";
$stmt->bind_param("s", $search_term);
$stmt->execute();
$result = $stmt->get_result();

$suggestions = [];
while ($row = $result->fetch_assoc()) {
    $suggestions[] = $row;
}

echo json_encode($suggestions);
?>
