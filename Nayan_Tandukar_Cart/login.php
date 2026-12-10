<?php
session_start();
include("connection.php");

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Retrieve form data
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // Check if email exists in the database
    $query = "SELECT * FROM users WHERE email = '$email'";
    $result = $conn->query($query);

    if ($result && $result->num_rows > 0) {
        // Fetch user data
        $user = $result->fetch_assoc();

        // Verify password
        if (password_verify($password, $user['password'])) {
            // Store user info in session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_email'] = $user['email'];

            // Redirect based on email
            if ($email === 'nayantandukar@gmail.com') {
                echo "<script>alert('Welcome, Admin!'); window.location.href='admin/admin_dashboard.php';</script>";
            } else {
                echo "<script>alert('Login successful!'); window.location.href='user/user_dashboard.php';</script>";
            }
            exit();
        } else {
            echo "<script>alert('Invalid password!'); window.location.href='login.php';</script>";
            exit();
        }
    } else {
        echo "<script>alert('Email does not exist! Please register first.'); window.location.href='register.php';</script>";
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — N:Album Store</title>
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include("navbar.php"); ?>

    <div class="container py-4">
        <div class="auth-card">
            <h3 class="text-center mb-1">Welcome back</h3>
            <p class="text-muted text-center mb-4">Sign in to your N:Album Store account</p>
            <form method="POST">
                <div class="form-group">
                    <label for="email" class="font-weight-medium">Email address</label>
                    <input type="email" class="form-control" id="email" name="email" placeholder="you@example.com" required>
                </div>
                <div class="form-group">
                    <label for="password" class="font-weight-medium">Password</label>
                    <input type="password" class="form-control" id="password" name="password" placeholder="Enter your password" required>
                </div>
                <button type="submit" class="btn btn-primary btn-block mt-4">Sign In</button>
                <div class="text-center mt-3">
                    <small class="text-muted">Don't have an account? <a href="register.php">Create one</a></small>
                </div>
            </form>
        </div>
    </div>
    <?php include("footer.php"); ?>
</body>
</html>
