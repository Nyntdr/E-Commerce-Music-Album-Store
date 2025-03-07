<?php
session_start();
include("connection.php");

// Use email for deleting user
if (isset($_GET['email'])) {
    $email = mysqli_real_escape_string($conn, $_GET['email']);

    // Ensure admin cannot delete themselves
    if ($email === 'nayantandukar@gmail.com') {
        echo "<script>alert('You cannot delete the admin account.'); window.location.href='users.php';</script>";
        exit();
    }

    $query = "DELETE FROM users WHERE email = '$email'";
    if ($conn->query($query) === TRUE) {
        echo "<script>alert('User deleted successfully!'); window.location.href='users.php';</script>";
    } else {
        echo "<script>alert('Error deleting user: " . $conn->error . "'); window.location.href='users.php';</script>";
    }
} else {
    echo "<script>alert('No email provided.'); window.location.href='users.php';</script>";
}
?>
