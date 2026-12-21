<?php
// Database connection (adjust parameters accordingly)
$servername = "localhost";
$username = "root"; // or your database username
$password = ""; // or your database password
$dbname = "cakebakery1"; // your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Capture form data and sanitize inputs
    $customer_name = mysqli_real_escape_string($conn, $_POST['customer_name']);
    $item_name = mysqli_real_escape_string($conn, $_POST['item_name']);
    $quantity = intval($_POST['quantity']); // Ensure it's an integer

    // Insert order data into the database
    $sql = "INSERT INTO orders (customer_name, item_name, quantity) 
            VALUES ('$customer_name', '$item_name', '$quantity')";

    if ($conn->query($sql) === TRUE) {
        echo "Order placed successfully!";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

// Close the connection
$conn->close();
?>
