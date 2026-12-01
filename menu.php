<?php
include 'db.php';

$result = mysqli_query($conn, "SELECT * FROM menu");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu - The Taste Hub</title>

    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<nav>
    <h2 class="logo">The Taste Hub</h2>
    <a href="index.html">Home</a>
    <a href="about.html">About</a>
    <a href="menu.php">Menu</a>
    <a href="gallery.html">Gallery</a>
    <a href="contact.html">Contact</a>
</nav>


<h1>Our Menu</h1>

<div class="cards">

<div class="card">
<img src="images/burger.jpg">
<h3>Burger</h3>
<p>Fresh Chicken Burger</p>
<p>Price: Rs. 450</p>
</div>


<div class="card">
<img src="images/pizza.jpg">
<h3>Pizza</h3>
<p>Cheesy Pizza</p>
<p>Price: Rs. 1200</p>
</div>


<div class="card">
<img src="images/pasta.jpg">
<h3>Pasta</h3>
<p>Italian Style Pasta</p>
<p>Price: Rs. 600</p>
</div>

</div>


<footer>
<p>© 2026 The Taste Hub | All Rights Reserved</p>
</footer>


</body>
</html>