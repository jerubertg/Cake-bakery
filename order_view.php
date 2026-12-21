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

// Fetch ordered items along with address and date from the database
$sql = "SELECT order_id, customer_name, item_name, quantity, address, date FROM orders";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ordered Items - Cake Management System</title>
    <link rel="stylesheet" href="orderitem.css">
</head>
<body>
    <div class="orders-container">
        <h1>Ordered Items</h1>
        <table class="orders-table">
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Customer Name</th>
                    <th>Item Name</th>
                    <th>Quantity</th>
                    <th>Address</th> <!-- Display Address -->
                    <th>Date</th> <!-- Display Date -->
                    <th>Action</th> <!-- Column for actions like "Mark as Delivered" -->
                </tr>
            </thead>
            <tbody>
                <?php
                // Check if the query returned any rows
                if ($result->num_rows > 0) {
                    // Output data of each row
                    while($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . $row['order_id'] . "</td>";
                        echo "<td>" . $row['customer_name'] . "</td>";
                        echo "<td>" . $row['item_name'] . "</td>";
                        echo "<td>" . $row['quantity'] . "</td>";
                        echo "<td>" . $row['address'] . "</td>"; // Display the Address
                        echo "<td>" . $row['date'] . "</td>"; // Display the Date
                        // Create a form for the "Mark as Delivered" button
                        echo "<td>
                                <form action='delete_order.php' method='POST'>
                                    <input type='hidden' name='order_id' value='" . $row['order_id'] . "'>
                                    <button type='submit' class='status-btn'>Mark as Delivered</button>
                                </form>
                              </td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='7'>No orders found</td></tr>"; // Adjusted colspan to 7
                }

                // Close the connection
                $conn->close();
                ?>
            </tbody>
        </table>
    </div>
</body>
</html>
