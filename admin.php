<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>admin page</title>
	<link rel="stylesheet" type="text/css" href="feedback.css">
</head>
<body>
	 <nav class="navbar">
        <div class="logo">
            <h2>Cake Heaven</h2>
        </div>
        <ul class="nav-links">
            <li><a href="home.html">Home</a></li>
            
            <li><a href="order_view.php">View Orders</a></li>
            
            <li><a href="review.php">reviews</a></li>
            
        </ul>
    </nav>
</body>
</html>
    <?php
// Database connection (replace with your actual database details)
$servername = "localhost";
$username = "root";  // Your DB username
$password = "";  // Your DB password
$dbname = "cakebakery1";  // Your DB name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch feedback from the database
$sql = "SELECT * FROM feedback ORDER BY submitted_at DESC";
$result = $conn->query($sql);

// Check if there are any results 
       

   
    


