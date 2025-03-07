<?php
session_start();

// Check if the OTP is valid
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $otpEntered = $_POST["otp"];

    if ($otpEntered == $_SESSION['otp']) {
        // OTP is correct, now register the user
        $conn = new mysqli("localhost", "root", "", "album_store");

        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        $email = $_SESSION['email'];
        $name = $_SESSION['name'];
        $password = password_hash($_SESSION['password'], PASSWORD_DEFAULT); // Secure password hash

        // Insert into the database
        $stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $email, $password);
        if ($stmt->execute()) {
            echo "Registration successful!";
        } else {
            echo "Error: " . $conn->error;
        }

        session_unset(); // Clear session data
        session_destroy();

        $conn->close();
    } else {
        echo "Invalid OTP. Please try again.";
    }
}
?>

<form method="POST" action="verify_otp.php">
    <input type="text" name="otp" placeholder="Enter OTP" required>
    <button type="submit">Verify OTP</button>
</form>
