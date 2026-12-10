<?php
require_once __DIR__ . '/../connection.php';

$ref_id = $_GET['oid']; // Reference ID

// Update transaction to failed
$stmt = $conn->prepare("UPDATE transactions SET status='failed' WHERE reference_id=?");
$stmt->bind_param('s', $ref_id);
$stmt->execute();
$stmt->close();

echo "Payment Failed!";
?>
