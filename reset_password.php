<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    // Validate input
    if (empty($new_password) || empty($confirm_password)) {
        echo "Please enter and confirm your new password.";
    } elseif ($new_password !== $confirm_password) {
        echo "Passwords do not match.";
    } else {
        // Database connection
        $h = "localhost";
        $p = "";
        $us = "root";
        $db = "cakebakery1";
        $tab_name = "customers";
        $column_email = "email";
        $column_pass = "password";

        // Establish MySQL connection
        $conn = mysqli_connect($h, $us, $p, $db);

        if (!$conn) {
            die("Connection failed: " . mysqli_connect_error());
        }

        // Update the password for the user
        $sql = "UPDATE $tab_name SET $column_pass = ? WHERE $column_email = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $new_password,$email);

        if ($stmt->execute()) {
            echo "Your password has been updated successfully!";
            // Redirect to login page after successful password reset
            header("refresh:3;url=signin.php");
            exit();
        } else {
            echo "Error updating password.";
        }

        // Close the connection
        $conn->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password</title>
    <link rel="stylesheet" href="reset_password.css">
</head>
<body>
    <h2>Reset Your Password</h2>

    <?php
    if (isset($_GET['email'])) {
        $email = $_GET['email'];
        echo '<form method="POST" action="reset_password.php">
                <input type="hidden" name="email" value="' . htmlspecialchars($email) . '">
                <label for="new_password">New Password:</label>
                <input type="password" name="new_password" id="new_password" required><br><br>
                <label for="confirm_password">Confirm New Password:</label>
                <input type="password" name="confirm_password" id="confirm_password" required><br><br>
                <button type="submit">Reset Password</button>
              </form>';
    } else {
        echo "Invalid password reset link.";
    }
    ?>
</body>
</html>
