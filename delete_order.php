<?php
// Connect to the database
$servername = "localhost";
$username = "root";  // Your database username
$password = "";      // Your database password
$dbname = "cakebakery1"; // Your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if the order_id is set in the POST request
if (isset($_POST['order_id'])) {
    $order_id = intval($_POST['order_id']); // Get the order_id from the form input

    // Prepare the SQL query to delete the order from the database
    $sql = "DELETE FROM orders WHERE order_id = $order_id";

    // Execute the query and check for success
    if ($conn->query($sql) === TRUE) {
        // Redirect back to the orders page (or display a success message)
        header("Location: order_view.php"); // Replace 'orders_page.php' with your orders page name
        exit;
    } else {
        echo "Error: " . $conn->error;
    }
} else {
    echo "No order selected!";
}

// Close the connection
$conn->close();
?>
