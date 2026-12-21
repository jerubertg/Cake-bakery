<?php
// Database connection (adjust parameters accordingly)
$servername = "localhost";
$username = "root"; // your database username
$password = ""; // your database password
$dbname = "cakebakery1"; // your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// If the customer name is passed via URL or session (e.g., $_SESSION['customer_name'])
// Or you can modify this part to use the customer session
if (isset($_GET['customer_name'])) {
    $customer_name = $_GET['customer_name']; // Get the customer name from the URL parameter
} else {
    // Fallback: if no customer_name is provided, show an error or redirect
    echo "No customer specified.";
    exit();
}

// Fetch orders for the specific customer
$sql = "SELECT * FROM orders WHERE customer_name = ? ORDER BY date DESC"; // Orders sorted by most recent
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $customer_name); // Bind the customer name to the query
$stmt->execute();
$result = $stmt->get_result();

// Check if any orders exist for this customer
if ($result->num_rows > 0) {
    // Output the orders in a table
    echo "<h1>Your Orders</h1>";
    echo "<table border='1'>
            <tr>
                <th>Order ID</th>
                <th>Item Name</th>
                <th>Quantity</th>
                <th>Address</th>
                <th>Order Date</th>
            </tr>";

    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>" . $row['order_id'] . "</td>
                <td>" . $row['item_name'] . "</td>
                <td>" . $row['quantity'] . "</td>
                <td>" . $row['address'] . "</td>
                <td>" . $row['date'] . "</td>
              </tr>";
    }

    echo "</table>";
} else {
    echo "<p>No orders found for this customer.</p>";
}

// Close the connection
$conn->close();
?>
