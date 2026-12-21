<?php
$h = "localhost";
$p = "";
$us = "root";
$db = "cakebakery1";
$tab_name = "customers";
$column_name = 'name';  // Add a new variable for the name column
$column_email = 'email';
$column_pass = 'password';

// Establish a MySQL connection
$conn = mysqli_connect($h, $us, $p, $db);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $pass = $_POST['password'];

    // Sanitize and validate email and password
    $name = mysqli_real_escape_string($conn, $name);
    $email = mysqli_real_escape_string($conn, $email);
    $pass = mysqli_real_escape_string($conn, $pass);

    // Check if the email already exists
    $sql_check = "SELECT $column_email FROM $tab_name WHERE $column_email = '$email'";
    $result_check = $conn->query($sql_check);

    if ($result_check->num_rows > 0) {
        echo "Email already exists. Please use a different email.";
    } else {
        // Insert new user data into the database
        $sql_insert = "INSERT INTO $tab_name ($column_name, $column_email, $column_pass) VALUES ('$name','$email', '$pass')";
        if ($conn->query($sql_insert) === TRUE) {
            echo "Signup successful! You can now login.";
        } else {
            echo "Error: " . $conn->error;
        }
    }
}

// Close the MySQL connection
$conn->close();
?>
