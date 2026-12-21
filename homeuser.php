<?php
session_start(); // Start the session to access the session variables

// Check if the user is logged in
if (!isset($_SESSION['username'])) {
    // If the session does not have a username, redirect to the login page
    header('Location: index.php'); // Or wherever your login page is
    exit();
}

$username = $_SESSION['username']; // Get the logged-in user's name
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cake Management System - Home</title>
    <link rel="stylesheet" href="index.css">
</head>
<body>
    <!-- Navbar Section -->
    <nav class="navbar">
        <div class="logo">
            <h2>🍰Cake Heaven</h2>
            <div class="welcome-message">
        <h1>Welcome, <?php echo htmlspecialchars($username); ?>!</h1> <!-- Display the logged-in username -->
    </div>
        </div>
        <ul class="nav-links">
            <li><a href="#">Home</a></li>
            <li><a href="#about">About us</a></li>
            <li><a href="order_from.php">Order Now</a></li>
            <li><a href="feedback.html">Feedback</a></li>
            <li><a href="index.html">Log out</a></li> <!-- You can handle logout logic here -->
        </ul>
    </nav>

    <!-- Display Username at the Top -->
    

    <!-- Banner Section -->
    <section class="banner">
        <div class="banner-text">
            <h1>Welcome to JERU'S CAKE SHOP!</h1>
            <p>Your one-stop destination for delicious cakes.</p>
            <a href="order_from.php" class="btn">Order Now</a>
        </div>
    </section>

    <!-- Featured Cakes Section -->
    <section class="featured-cakes" id="featured-cakes">
        <h2>Our Featured Cakes 🍰</h2>
        <div class="cakes-container">
            <div class="cake">
                <img src="cake images/cake1.jpeg" alt="Chocolate Cake">
                <h3>Chocolate Cake</h3>
                <p>Rich and moist chocolate cake with creamy frosting.</p>
            </div>
            <div class="cake">
                <img src="cake images/cake2.jpeg" alt="Vanilla Cake" >
                <h3>Vanilla Cake</h3>
                <p>A classic vanilla cake with light buttercream frosting.</p>
            </div>
            <div class="cake">
                <img src="cake images/cake4.jpeg" alt="Red Velvet Cake">
                <h3>Red Velvet Cake</h3>
                <p>Beautiful red cake with smooth cream cheese frosting.</p>
                
            </div>
            <div class="cake">
                <img src="cake images/download.jfif" alt="Chocolate Cake">
                <h3>Chocolate Cake</h3>
                <p>Rich and moist chocolate cake with creamy frosting.</p>

            </div>
            <div class="cake">
                <img src="cake images/12.jfif" alt="Chocolate Cake">
                <h3>Chocolate Cake</h3>
                <p>Rich and moist chocolate cake with creamy frosting.</p>
            </div>
            <div class="cake">
                <img src="cake images/13.jfif" alt="Chocolate Cake">
                <h3>Chocolate Cake</h3>
                <p>Rich and moist chocolate cake with creamy frosting.</p>
            </div>
            <div class="cake">
                <img src="cake images/14.jfif" alt="Chocolate Cake">
                <h3>Chocolate Cake</h3>
                <p>Rich and moist chocolate cake with creamy frosting.</p>
            </div>
        </div>
    </section>
    <section class="about" id="about">
        <h1>About us</h1>
        <p>Welcome to Cake Heaven, where passion, creativity, and the finest ingredients come together to create the most irresistible cakes and treats. 
            Founded with a love for baking, we specialize in crafting beautifully designed cakes that are not only visually stunning but also melt in your mouth with every bite.

            At Cake Heaven, we believe that every celebration deserves something special, and our cakes are the perfect way to make your moments unforgettable. Whether you're planning a wedding, a birthday, or any occasion, we offer a wide variety of flavors and custom designs tailored to your preferences. 
            From classic favorites to unique and innovative creations, we take pride in delivering the highest quality cakes made with love.
            
            Our team of expert bakers and decorators is dedicated to providing an exceptional experience, ensuring that your cake not only tastes amazing but also reflects the essence of your event. With attention to detail, creativity, and a commitment to using only the best ingredients, Cake Heaven is your go-to destination for all things sweet.
            
            Indulge in the joy of our delightful treats and let us bring your sweet dreams to life. Thank you for choosing Cake Heaven – where every bite feels like a little piece of heaven!</p>
    </section>

    <!-- Footer Section -->
    <footer class="footer" id="footer">
        <p>&copy; 2024 🍰Cake Heaven. All rights reserved.</p>
    </footer>
</body>
</html>
