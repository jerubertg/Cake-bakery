<?php
$h = "localhost";
$p = "";
$us = "root";
$db = "cakebakery1";
$tab_name = "admin";
$column_email = 'EMAIL'; 
$column_pass = 'PASSWORD'; 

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

        // Query to fetch the stored password hash from the database
        $sql_check = "SELECT $column_email, $column_pass FROM $tab_name WHERE $column_email = ?";
        $stmt = $conn->prepare($sql_check);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result_check = $stmt->get_result();

        // Check if email exists
        if ($result_check->num_rows > 0) {
            // Fetch the stored hashed password
            $row = $result_check->fetch_assoc();
            $stored_pass = $row[$column_pass];
           
            
            // Check if the entered password matches the stored password hash
            if ($pass==$stored_pass) {
                echo "Login successful! Welcome back.";
                header('Location: admin.html');
                exit();  // Always use exit after header to stop script execution
            } else {
                echo "Invalid password.";
            }
        } else {
            echo "Email not found. Please check your email or sign up.";
        }
    }
}

// Close the MySQL connection
$conn->close();
?>
