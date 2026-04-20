<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: login.html');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu - Asante Hotel</title>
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
                <li><a href="menu.php" class="active"><i class="fas fa-utensils"></i> Menu</a></li>
                <li><a href="order.php"><i class="fas fa-shopping-cart"></i> Order</a></li>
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
            <h1>Our Menu</h1>
            <p>Delicious African & International Cuisine</p>
        </div>
    </section>

    <!-- Menu Section -->
    <section class="menu-section">
        <div class="container">
            <div class="menu-grid">
                <!-- Main Dishes -->
                <div class="menu-category">
                    <h2 class="category-title"><i class="fas fa-utensils"></i> Main Dishes</h2>
                    <div class="menu-items">
                        <div class="menu-item">
                            <div class="item-header">
                                <h3>Grilled Chicken</h3>
                                <span class="price">5,000 RWF</span>
                            </div>
                            <p class="item-desc">Served with rice, vegetables, and special sauce</p>
                            <button class="btn-order" onclick="orderItem('Grilled Chicken', '5000')">Order Now</button>
                        </div>
                        <div class="menu-item">
                            <div class="item-header">
                                <h3>Beef Burger</h3>
                                <span class="price">3,500 RWF</span>
                            </div>
                            <p class="item-desc">Juicy beef patty with fries and tomato sauce</p>
                            <button class="btn-order" onclick="orderItem('Beef Burger', '3500')">Order Now</button>
                        </div>
                        <div class="menu-item">
                            <div class="item-header">
                                <h3>Pilau</h3>
                                <span class="price">4,000 RWF</span>
                            </div>
                            <p class="item-desc">Spiced rice with tender meat and vegetables</p>
                            <button class="btn-order" onclick="orderItem('Pilau', '4000')">Order Now</button>
                        </div>
                        <div class="menu-item">
                            <div class="item-header">
                                <h3>Roasted Fish</h3>
                                <span class="price">6,000 RWF</span>
                            </div>
                            <p class="item-desc">Fresh tilapia with herbs and lemon</p>
                            <button class="btn-order" onclick="orderItem('Roasted Fish', '6000')">Order Now</button>
                        </div>
                    </div>
                </div>

                <!-- Drinks -->
                <div class="menu-category">
                    <h2 class="category-title"><i class="fas fa-glass-cheers"></i> Drinks</h2>
                    <div class="menu-items">
                        <div class="menu-item">
                            <div class="item-header">
                                <h3>Fresh Juice</h3>
                                <span class="price">1,500 RWF</span>
                            </div>
                            <p class="item-desc">Orange, Mango, or Passion fruit</p>
                            <button class="btn-order" onclick="orderItem('Fresh Juice', '1500')">Order Now</button>
                        </div>
                        <div class="menu-item">
                            <div class="item-header">
                                <h3>Soda</h3>
                                <span class="price">1,000 RWF</span>
                            </div>
                            <p class="item-desc">Coca Cola, Fanta, Sprite</p>
                            <button class="btn-order" onclick="orderItem('Soda', '1000')">Order Now</button>
                        </div>
                        <div class="menu-item">
                            <div class="item-header">
                                <h3>Water</h3>
                                <span class="price">500 RWF</span>
                            </div>
                            <p class="item-desc">Bottled mineral water</p>
                            <button class="btn-order" onclick="orderItem('Water', '500')">Order Now</button>
                        </div>
                        <div class="menu-item">
                            <div class="item-header">
                                <h3>Coffee/Tea</h3>
                                <span class="price">1,200 RWF</span>
                            </div>
                            <p class="item-desc">Hot coffee or tea with milk</p>
                            <button class="btn-order" onclick="orderItem('Coffee/Tea', '1200')">Order Now</button>
                        </div>
                    </div>
                </div>

                <!-- Desserts -->
                <div class="menu-category">
                    <h2 class="category-title"><i class="fas fa-birthday-cake"></i> Desserts</h2>
                    <div class="menu-items">
                        <div class="menu-item">
                            <div class="item-header">
                                <h3>Ice Cream</h3>
                                <span class="price">2,000 RWF</span>
                            </div>
                            <p class="item-desc">Vanilla, Chocolate, Strawberry</p>
                            <button class="btn-order" onclick="orderItem('Ice Cream', '2000')">Order Now</button>
                        </div>
                        <div class="menu-item">
                            <div class="item-header">
                                <h3>Cake Slice</h3>
                                <span class="price">2,500 RWF</span>
                            </div>
                            <p class="item-desc">Chocolate or carrot cake</p>
                            <button class="btn-order" onclick="orderItem('Cake Slice', '2500')">Order Now</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="main-footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-col">
                    <h4>Asante Hotel</h4>
                    <p>Your comfort is our priority.</p>
                </div>
                <div class="footer-col">
                    <h4>Quick Links</h4>
                    <ul>
                        <li><a href="about.php">About Us</a></li>
                        <li><a href="menu.php">Menu</a></li>
                        <li><a href="contact.php">Contact</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h4>Contact</h4>
                    <p><i class="fas fa-phone"></i> +250 725636500</p>
                    <p><i class="fas fa-envelope"></i> info@asantehotel.com</p>
                    <p><i class="fas fa-map-marker-alt"></i> Rubavu, Kigali, Rwanda</p>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2026 Asante Hotel. All Rights Reserved.</p>
            </div>
        </div>
    </footer>

    <script>
    function orderItem(itemName, price) {
        // Store selected item in sessionStorage
        sessionStorage.setItem('selectedItem', itemName);
        sessionStorage.setItem('selectedPrice', price);
        // Redirect to order page
        window.location.href = 'order.php?item=' + encodeURIComponent(itemName) + '&price=' + encodeURIComponent(price);
    }
    </script>
</body>
</html>