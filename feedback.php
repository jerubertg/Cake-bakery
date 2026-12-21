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

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $mood = $_POST['mood'];
    $feedback = $_POST['feedback'];

    // Insert feedback into the database
    $sql = "INSERT INTO feedback (name, mood, feedback) VALUES ('$name', '$mood', '$feedback')";

    if ($conn->query($sql) === TRUE) {
        // Display thank you message based on mood
        if ($mood == "SATISFIED") {
            echo "<h2>Thank you for your feedback, $name! 😊😍</h2>";
        } else {
            echo "<h2>Thank you for your feedback, $name! ✌️😌</h2>";
            echo "<h2>We are working on your feedback!</h2>";
        }
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

$conn->close();
?>



<HEAD>
    <style>
        body {
    background-image: url("bgforsignup.jpg");
    background-size: cover;
    background-repeat: no-repeat;
    font-family: 'Arial', sans-serif;
    background-color: #f7f7f7;
    color: #333;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}
a{
    background-color: #f7a6b8;
    color: white;
    border: none;
    padding: 15px;
    font-size: 18px;
    border-radius: 5px;
    cursor: pointer;
    transition: background-color 0.3s ease;
    width: 100%;
    text-decoration:none;
}
h2
{
    color: #333;
}

a:hover {
    background-color: #f54f6d;
}
    </style>
</HEAD>
<body>
    <from action="homeuser.php" method='post'>
        <a href="homeuser.php">GO To HOME</a>
</form>
</body>
</html>
