<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];

    // Validate email format
    if (empty($email)) {
        echo "Please enter your email address.";
    } else {
        $h = "localhost";
        $p = "";
        $us = "root";
        $db = "cakebakery1";
        $tab_name = "customers";
        $column_email = "email";

        // Establish MySQL connection
        $conn = mysqli_connect($h, $us, $p, $db);

        if (!$conn) {
            die("Connection failed: " . mysqli_connect_error());
        }

        // Check if the email exists in the database
        $sql = "SELECT * FROM $tab_name WHERE $column_email = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            // Email exists, generate a reset link (you can use a token, for simplicity we'll just redirect for now)
            // Normally, you'd send the user an email with a reset token (e.g., a hashed value)

            echo "A password reset link has been sent to your email address.";

            // Example of sending a redirect to the reset password page
            // Normally, you would also send an email to the user here with a link

            // Redirection (simulated)
            header("refresh:5;url=reset_password.php?email=" . urlencode($email));
            exit();
        } else {
            echo "Email not found.";
        }

        // Close the MySQL connection
        $conn->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password</title>
    <link rel="stylesheet" href="reset_password.css">
</head>
<body>
    <h2>Forgot Password</h2>
    <form method="POST" action="forgot_password.php">
        <label for="email">Enter your email:</label>
        <input type="email" name="email" id="email" required>
        <button type="submit">Reset Password</button>
    </form>
</body>
</html>
