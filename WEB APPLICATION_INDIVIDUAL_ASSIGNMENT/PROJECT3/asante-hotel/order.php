<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: login.html');
    exit();
}

$conn = new mysqli("localhost", "root", "", "asante_hotel");
if ($conn->connect_error) {
    die("Connection failed");
}

$selectedItem = isset($_GET['item']) ? $_GET['item'] : '';
$selectedPrice = isset($_GET['price']) ? $_GET['price'] : '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $menu = $_POST['menu'];
    $address = $_POST['address'];
    $date = $_POST['date'];

    $sql = "INSERT INTO orders (fullname, email, phone, menu, address, order_date)
    VALUES ('$fullname', '$email', '$phone', '$menu', '$address', '$date')";
    $conn->query($sql);
    echo "<div style='color:green;text-align:center;padding:20px;'>Order saved successfully!</div>";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Food - Asante Hotel</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="main-nav">
        <div class="nav-container">
            <div class="nav-brand">
                <i class="fas fa-hotel"></i>
                <span>Asante Hotel</span>
            </div>
            <ul class="nav-menu">
                <li><a href="index.php"><i class="fas fa-home"></i> Home</a></li>
                <li><a href="about.php"><i class="fas fa-info-circle"></i> About</a></li>
                <li><a href="menu.php"><i class="fas fa-utensils"></i> Menu</a></li>
                <li><a href="order.php" class="active"><i class="fas fa-shopping-cart"></i> Order</a></li>
                <li><a href="gallery.php"><i class="fas fa-images"></i> Gallery</a></li>
                <li><a href="contact.php"><i class="fas fa-envelope"></i> Contact</a></li>
                <li><a href="logout.php" class="btn-logout"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            </ul>
            <div class="nav-toggle"><i class="fas fa-bars"></i></div>
        </div>
    </nav>

    <!-- Page Header -->
    <section class="page-header">
        <div class="header-content">
            <h1>Place Your Order</h1>
            <p>Fill in the details below to order your favorite meal</p>
        </div>
    </section>

    <!-- Order Form Section -->
    <section class="order-section">
        <div class="container">
            <div class="order-form-container">
                <form action="order.php" method="POST" class="order-form">
                    <div class="form-row">
                        <div class="form-group">
                            <label><i class="fas fa-user"></i> Full Name</label>
                            <input type="text" name="fullname" required placeholder="Enter your full name">
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-envelope"></i> Email</label>
                            <input type="email" name="email" required placeholder="Enter your email">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label><i class="fas fa-phone"></i> Phone</label>
                            <input type="text" name="phone" required placeholder="Enter your phone number">
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-utensils"></i> Select Menu</label>
                            <select name="menu" required>
                                <option value="">-- Select an item --</option>
                                <option value="Grilled Chicken" <?php echo $selectedItem == 'Grilled Chicken' ? 'selected' : ''; ?>>Grilled Chicken - 5,000 RWF</option>
                                <option value="Beef Burger" <?php echo $selectedItem == 'Beef Burger' ? 'selected' : ''; ?>>Beef Burger - 3,500 RWF</option>
                                <option value="Pilau" <?php echo $selectedItem == 'Pilau' ? 'selected' : ''; ?>>Pilau - 4,000 RWF</option>
                                <option value="Roasted Fish" <?php echo $selectedItem == 'Roasted Fish' ? 'selected' : ''; ?>>Roasted Fish - 6,000 RWF</option>
                                <option value="Fresh Juice" <?php echo $selectedItem == 'Fresh Juice' ? 'selected' : ''; ?>>Fresh Juice - 1,500 RWF</option>
                                <option value="Soda" <?php echo $selectedItem == 'Soda' ? 'selected' : ''; ?>>Soda - 1,000 RWF</option>
                                <option value="Water" <?php echo $selectedItem == 'Water' ? 'selected' : ''; ?>>Water - 500 RWF</option>
                                <option value="Coffee/Tea" <?php echo $selectedItem == 'Coffee/Tea' ? 'selected' : ''; ?>>Coffee/Tea - 1,200 RWF</option>
                                <option value="Ice Cream" <?php echo $selectedItem == 'Ice Cream' ? 'selected' : ''; ?>>Ice Cream - 2,000 RWF</option>
                                <option value="Cake Slice" <?php echo $selectedItem == 'Cake Slice' ? 'selected' : ''; ?>>Cake Slice - 2,500 RWF</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group full-width">
                        <label><i class="fas fa-map-marker-alt"></i> Delivery Address</label>
                        <textarea name="address" required placeholder="Enter your delivery address"></textarea>
                    </div>
                    <div class="form-group full-width">
                        <label><i class="fas fa-calendar"></i> Order Date</label>
                        <input type="date" name="date" required>
                    </div>
                    <button type="submit" class="btn-submit-order">
                        <i class="fas fa-shopping-bag"></i> Submit Order
                    </button>
                </form>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="main-footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-col">
                    <h4>Asante Hotel</h4>
                    <p><i class="fas fa-map-marker-alt"></i> Kigali, Rwanda</p>
                    <p><i class="fas fa-phone"></i> +250 788 000 000</p>
                    <p><i class="fas fa-envelope"></i> info@asantehotel.com</p>
                </div>
                <div class="footer-col">
                    <h4>Quick Links</h4>
                    <ul>
                        <li><a href="index.php">Home</a></li>
                        <li><a href="about.php">About Us</a></li>
                        <li><a href="menu.php">Menu</a></li>
                        <li><a href="contact.php">Contact</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h4>Follow Us</h4>
                    <p><i class="fab fa-facebook"></i> Facebook</p>
                    <p><i class="fab fa-instagram"></i> Instagram</p>
                    <p><i class="fab fa-twitter"></i> Twitter</p>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2026 Asante Hotel. All Rights Reserved.</p>
            </div>
        </div>
    </footer>

    <script src="script.js"></script>
</body>
</html>