<?php
session_start();

// Check if the user is logged in and is the admin
if (!isset($_SESSION['user_email']) || $_SESSION['user_email'] !== 'nayantandukar@gmail.com') {
    echo "<script>alert('Unauthorized access! Redirecting to login.'); window.location.href='../login.php';</script>";
    exit();
}

include("../connection.php"); // Database connection
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users — Admin Dashboard</title>
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <?php include("anavbar.php"); ?>

    <div class="page-header-bar">
        <div class="container d-flex flex-column flex-sm-row justify-content-between align-items-sm-center">
            <div>
                <h2>User Management</h2>
                <p>View, update, or remove registered user accounts.</p>
            </div>
            <a href="add_user.php" class="btn btn-primary btn-sm mt-3 mt-sm-0">+ Add User</a>
        </div>
    </div>

    <div class="container pb-5">
        <div class="table-card table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $query = "SELECT * FROM users";
                    $result = $conn->query($query);

                    if ($result->num_rows > 0) {
                        $counter = 1;
                        while ($row = $result->fetch_assoc()) {
                            echo "<tr>";
                            echo "<td class='font-weight-bold'>" . $counter++ . "</td>";
                            echo "<td>" . htmlspecialchars($row['name']) . "</td>";
                            echo "<td class='text-muted'>" . htmlspecialchars($row['email']) . "</td>";
                            echo "<td class='text-right'>
                                    <a href='update_user.php?email=" . urlencode($row['email']) . "' class='btn btn-primary btn-sm'>Update</a>
                                    <a href='delete_user.php?email=" . urlencode($row['email']) . "' class='btn btn-outline-danger btn-sm' onclick='return confirm(\"Are you sure you want to delete this user?\");'>Delete</a>
                                  </td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='4' class='text-center py-5 text-muted'>No users found</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <?php include("../footer.php"); ?>
</body>
</html>
