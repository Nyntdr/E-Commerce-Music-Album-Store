<?php
// Include PHPMailer classes
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require 'vendor/autoload.php'; // Assuming you have PHPMailer installed via Composer

// Database connection
$conn = new mysqli("localhost", "root", "", "album_store");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Validate inputs
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $password = trim($_POST["password"]);
    $confirm_password = trim($_POST["confirm_password"]);

    // Validate name, email, password, and confirm password (add your own validation rules here)

    // Check if email already exists
    $query = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $query->bind_param("s", $email);
    $query->execute();
    $result = $query->get_result();
    if ($result->num_rows > 0) {
        die("Email is already registered.");
    }

    // Generate OTP
    $otp = rand(100000, 999999); // 6 digit OTP

    // Send OTP via email
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'your_email@gmail.com'; // Your email
        $mail->Password = 'your_email_password'; // Your email password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        $mail->setFrom('your_email@gmail.com', 'Online Album Store');
        $mail->addAddress($email);

        $mail->isHTML(true);
        $mail->Subject = 'OTP for Email Verification';
        $mail->Body    = "Your OTP code is: <strong>$otp</strong>";

        $mail->send();

        // Store OTP in session to validate later
        session_start();
        $_SESSION['otp'] = $otp;
        $_SESSION['email'] = $email;

        echo "OTP has been sent to your email. Please verify it.<br>";
        echo "<a href='verify_otp.php'>Verify OTP</a>";

    } catch (Exception $e) {
        echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
    }
}
$conn->close();
?>
