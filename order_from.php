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

// Fetch cake data from the database
$sql = "SELECT cake_name FROM cakes";
$result = $conn->query($sql);

// If the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data
    $customer_name = $_POST['customer_name'];
    $item_name = $_POST['item_name'];
    $quantity = $_POST['quantity'];
    $address = $_POST['address']; 
    $date = $_POST['date']; // Get the date input by the user

    // Debugging: Check if date is being received correctly
    echo "Date received: " . $date . "<br>";

    // Validate the date (check if it's not empty and in the correct format)
    if (empty($date) || !preg_match("/^\d{4}-\d{2}-\d{2}$/", $date)) {
        echo "<p>Error: Invalid date format. Please enter a valid date.</p>";
        exit(); // Stop further execution if the date is invalid
    }

    // Construct the SQL query to insert order data
    $query = "INSERT INTO orders (customer_name, item_name, quantity, address, date) 
              VALUES ('$customer_name', '$item_name', '$quantity', '$address', '$date')";

    // Execute the query
    if ($conn->query($query) === TRUE) {
        echo "<p>Order placed successfully!</p>";
    } else {
        echo "<p>Error placing order: " . $conn->error . "</p>";
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Cake</title>
    <link rel="stylesheet" type="text/css" href="style2.css">
</head>
<body>
    <h1>Place Your Cake Order</h1>
    <form action="order.php" method="POST">
        <a href="oderviewcustomer.php">View Orders</a>
        <label for="customer_name">Your Name:</label>
        <input type="text" id="customer_name" name="customer_name" required>

        <label for="item_name">Select Cake:</label>
        <select id="item_name" name="item_name" required>
            <!-- Populate cake options dynamically from the database -->
            <option value="">Select a cake</option>
            <?php
            if ($result->num_rows > 0) {
                // Output data for each row
                while($row = $result->fetch_assoc()) {
                    echo "<option value='" . $row["cake_name"] . "'>" . $row["cake_name"] . "</option>";
                }
            } else {
                echo "<option value=''>No cakes available</option>";
            }
            ?>
        </select>

        <label for="quantity">Quantity:</label>
        <input type="number" id="quantity" name="quantity" required min="1">

        <label for="address">Delivery Address:</label>
        <textarea id="address" name="address" required></textarea>

        <!-- Add date input field -->
        <label for="date">Delivery Date:</label>
        <input type="date" id="date" name="date" required>

        <label for="message">Message on the Cake:</label>
        <input type="text" id="message" name="message" value="Happy Birthday!">

        <button type="submit">Place Order</button>
    </form>

    <?php
    // Close the connection
    $conn->close();
    ?>
</body>
</html>
