<?php
session_start(); // Start the session to store user data

$h = "localhost";
$p = "";
$us = "root";
$db = "cakebakery1";
$tab_name = "customers";
$column_email = 'email'; 
$column_pass = 'password'; 
$column_name = 'name'; // Add name column

// Establish a MySQL connection
$conn = mysqli_connect($h, $us, $p, $db);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $email = $_POST['email'];
    $pass = $_POST['password'];

    // Validate input: Make sure email and password are not empty
    if (empty($email) || empty($pass)) {
        echo "Email and password are required.";
    } else {
        // Sanitize and validate email and password
        $email = mysqli_real_escape_string($conn, $email);
        $pass = mysqli_real_escape_string($conn, $pass);

        // Query to fetch the stored password hash and username from the database
        $sql_check = "SELECT $column_email, $column_pass, $column_name FROM $tab_name WHERE $column_email = ?";
        $stmt = $conn->prepare($sql_check);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result_check = $stmt->get_result();

        // Check if email exists
        if ($result_check->num_rows > 0) {
            // Fetch the stored hashed password and name
            $row = $result_check->fetch_assoc();
            $stored_pass = $row[$column_pass];
            $username = $row[$column_name]; // Store the username in a variable

            // Check if the entered password matches the stored password hash
            if ($pass == $stored_pass) {
                // Store the username in a session variable
                $_SESSION['username'] = $username;
                echo "Login successful! Welcome back.";
                header('Location: homeuser.php');
                exit();  // Always use exit after header to stop script execution
            } else {
                echo "<h1>Invalid password.</h1>";
            }
        } else {
            echo "<h1>Email not found. Please check your email or sign up.</h1>";
        }
    }
}

// Close the MySQL connection
$conn->close();
?>
