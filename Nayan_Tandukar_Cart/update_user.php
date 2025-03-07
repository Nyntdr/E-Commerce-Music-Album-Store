<?php
session_start();

// Ensure the user is logged in (optional, for security)
if (!isset($_SESSION['user_email'])) {
    echo "<script>alert('Unauthorized access! Redirecting to login.'); window.location.href='login.php';</script>";
    exit();
}

include("connection.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Retrieve form data
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $confirm_password = mysqli_real_escape_string($conn, $_POST['confirm_password']);

    // Validate that the email exists in the database
    $check_user_query = "SELECT * FROM users WHERE email = '$email'";
    $result = $conn->query($check_user_query);

    if ($result->num_rows === 0) {
        echo "<script>alert('User does not exist!'); window.location.href='users.php';</script>";
        exit();
    }

    // Validate that passwords match
    if ($password !== $confirm_password) {
        echo "<script>alert('Passwords do not match!'); window.location.href='update-user.php?email=$email';</script>";
        exit();
    }

    // Hash the new password if it's not empty
    if (!empty($password)) {
        $hashed_password = password_hash($password, PASSWORD_BCRYPT);
        $update_query = "UPDATE users SET name='$name', password='$hashed_password' WHERE email='$email'";
    } else {
        $update_query = "UPDATE users SET name='$name' WHERE email='$email'";
    }

    // Execute the update query
    if ($conn->query($update_query) === TRUE) {
        echo "<script>alert('User updated successfully!'); window.location.href='users.php';</script>";
    } else {
        echo "<script>alert('Error updating user: " . $conn->error . "'); window.location.href='users.php';</script>";
    }
}

// Fetch user data for pre-filling the form
if (isset($_GET['email'])) {
    $email = mysqli_real_escape_string($conn, $_GET['email']);
    $user_query = "SELECT * FROM users WHERE email = '$email'";
    $user_result = $conn->query($user_query);

    if ($user_result->num_rows === 1) {
        $user = $user_result->fetch_assoc();
    } else {
        echo "<script>alert('User not found!'); window.location.href='users.php';</script>";
        exit();
    }
} else {
    echo "<script>alert('Invalid access!'); window.location.href='users.php';</script>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update User</title>
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
        .form-container {
            max-width: 500px;
            margin: 50px auto;
        }
    </style>
    <script>
        // Client-side validation
        function validateForm() {
            const name = document.getElementById("name").value;
            const password = document.getElementById("password").value;
            const confirmPassword = document.getElementById("confirm-password").value;

            // Name validation (only letters and spaces)
            const nameRegex = /^[A-Za-z\s]+$/;
            if (!nameRegex.test(name)) {
                alert("Name can only contain letters and spaces.");
                return false;
            }

            // Password validation (only if the password field is filled)
            if (password) {
                const passwordRegex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*[\d!@#$%^&*()]).{8,}$/;
                if (!passwordRegex.test(password)) {
                    alert("Password must be at least 8 characters long and contain at least one uppercase letter, one lowercase letter, and one special character or number.");
                    return false;
                }

                // Confirm password check
                if (password !== confirmPassword) {
                    alert("Passwords do not match.");
                    return false;
                }
            }

            return true;
        }
    </script>
</head>
<body>
    <?php include("navbar.php"); ?>
    <div class="container">
        <div class="form-container">
            <div class="card shadow p-4">
                <h3 class="text-center mb-4">Update User</h3>
                <form method="POST" onsubmit="return validateForm()">
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" readonly>
                    </div>
                    <div class="form-group">
                        <label for="name">Full Name</label>
                        <input type="text" class="form-control" id="name" name="name" value="<?php echo htmlspecialchars($user['name']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="password">New Password (optional)</label>
                        <input type="password" class="form-control" id="password" name="password" placeholder="Enter new password">
                    </div>
                    <div class="form-group">
                        <label for="confirm-password">Confirm New Password</label>
                        <input type="password" class="form-control" id="confirm-password" name="confirm_password" placeholder="Confirm new password">
                    </div>
                    <button type="submit" class="btn btn-primary btn-block">Update</button>
                </form>
            </div>
        </div>
    </div>
    <?php include("footer.php"); ?>
</body>
</html>
