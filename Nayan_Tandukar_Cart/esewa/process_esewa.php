<?php
session_start();
$host = 'localhost';
$user = 'root';
$password = ''; // Replace with your DB password
$database = 'ecomm'; // Replace with your DB name

$conn = new mysqli($host, $user, $password, $database);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// eSewa Test Credentials
define('ESEWA_MERCHANT_ID', 'EPAYTEST');
define('ESEWA_TEST_URL', 'https://uat.esewa.com.np/epay/main');
define('SUCCESS_URL', 'http://localhost/esewa/passed.php');
define('FAIL_URL', 'http://localhost/esewa/failed.php');

$user_email = $_SESSION['user_email'];
// Handle payment initiation
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $amount = $_POST['amount'];
    $reference_id = uniqid('REF');

    // Save the transaction to the database along with the user's email
    $stmt = $conn->prepare("INSERT INTO transactions (reference_id, amount, status, user_email) VALUES (?, ?, 'pending', ?)");
    $stmt->bind_param('sds', $reference_id, $amount, $user_email);

    if (!$stmt->execute()) {
        die("Database error: " . $stmt->error);
    }
    $stmt->close();

    // Redirect to eSewa payment page
    $payment_url = ESEWA_TEST_URL . "?amt=$amount&psc=0&pdc=0&txAmt=0&tAmt=$amount&pid=$reference_id&scd=" . ESEWA_MERCHANT_ID . "&su=" . urlencode(SUCCESS_URL) . "&fu=" . urlencode(FAIL_URL);
    header("Location: $payment_url");
    exit();
}
?>
