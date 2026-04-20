<?php
session_start();
$isLoggedIn = isset($_SESSION['user']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Asante Hotel - Welcome</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- LANDING PAGE (Before Login) -->
    <?php if (!$isLoggedIn): ?>
    <div class="landing-page">
        <div class="landing-bg"></div>
        <div class="landing-container">
            <div class="landing-header">
                <div class="landing-logo">
                    <i class="fas fa-hotel"></i>
                    <h1>Asante Hotel</h1>
                </div>
                <p class="tagline">Experience Luxury & Comfort in Rwanda</p>
            </div>
            
            <div class="landing-center">
                <div class="login-card">
                    <h2>Welcome</h2>
                    <p>Please login to access our services</p>
                    <div class="landing-buttons">
                        <a href="login.html" class="btn-primary btn-large">
                            <i class="fas fa-sign-in-alt"></i> Login
                        </a>
                        <a href="register.php" class="btn-secondary">
                            <i class="fas fa-user-plus"></i> Create Account
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="landing-features">
                <div class="landing-feature">
                    <i class="fas fa-bed"></i>
                    <span>Luxury Rooms</span>
                </div>
                <div class="landing-feature">
                    <i class="fas fa-utensils"></i>
                    <span>Fine Dining</span>
                </div>
                <div class="landing-feature">
                    <i class="fas fa-wifi"></i>
                    <span>Free WiFi</span>
                </div>
                <div class="landing-feature">
                    <i class="fas fa-concierge-bell"></i>
                    <span>24/7 Service</span>
                </div>
            </div>
            
            <div class="landing-footer">
                <p>&copy; 2026 Asante Hotel. All Rights Reserved.</p>
            </div>
        </div>
    </div>
    <?php else: ?>
    
    <!-- MAIN WEBSITE (After Login) -->
    <nav class="main-nav">
        <div class="nav-container">
            <div class="nav-brand">
                <i class="fas fa-hotel"></i>
                <span>Asante Hotel</span>
            </div>
            <ul class="nav-menu">
                <li><a href="index.php" class="active"><i class="fas fa-home"></i> Home</a></li>
                <li><a href="about.php"><i class="fas fa-info-circle"></i> About</a></li>
                <li><a href="menu.php"><i class="fas fa-utensils"></i> Menu</a></li>
                <li><a href="order.php"><i class="fas fa-shopping-cart"></i> Order</a></li>
                <li><a href="gallery.php"><i class="fas fa-images"></i> Gallery</a></li>
                <li><a href="contact.php"><i class="fas fa-envelope"></i> Contact</a></li>
                <li><a href="logout.php" class="btn-logout"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            </ul>
            <div class="nav-toggle">
                <i class="fas fa-bars"></i>
            </div>
        </div>
    </nav>

    <!-- HERO SECTION WITH SLIDESHOW -->
    <section class="hero-section">
        <div class="hero-slider">
            <div class="hero-slide active" style="background-image: url('hotel1.jpg');">
                <div class="hero-overlay"></div>
                <div class="hero-content">
                    <h2>Welcome to Asante Hotel</h2>
                    <p>Your comfort is our priority</p>
                    <a href="menu.php" class="btn-hero">Explore Menu</a>
                </div>
            </div>
            <div class="hero-slide" style="background-image: url('hotel2.jpg');">
                <div class="hero-overlay"></div>
                <div class="hero-content">
                    <h2>Luxury Accommodations</h2>
                    <p>Experience comfort like never before</p>
                    <a href="about.php" class="btn-hero">Learn More</a>
                </div>
            </div>
            <div class="hero-slide" style="background-image: url('hotel3.jpg');">
                <div class="hero-overlay"></div>
                <div class="hero-content">
                    <h2>Fine Dining Experience</h2>
                    <p>Delicious African & International cuisine</p>
                    <a href="menu.php" class="btn-hero">View Menu</a>
                </div>
            </div>
        </div>
        <div class="hero-nav">
            <span class="hero-dot active" onclick="goToSlide(0)"></span>
            <span class="hero-dot" onclick="goToSlide(1)"></span>
            <span class="hero-dot" onclick="goToSlide(2)"></span>
        </div>
    </section>

    <script>
        let currentSlide = 0;
        const slides = document.querySelectorAll('.hero-slide');
        const dots = document.querySelectorAll('.hero-dot');
        
        function goToSlide(n) {
            slides[currentSlide].classList.remove('active');
            dots[currentSlide].classList.remove('active');
            currentSlide = n;
            slides[currentSlide].classList.add('active');
            dots[currentSlide].classList.add('active');
        }
        
        setInterval(() => {
            slides[currentSlide].classList.remove('active');
            dots[currentSlide].classList.remove('active');
            currentSlide = (currentSlide + 1) % slides.length;
            slides[currentSlide].classList.add('active');
            dots[currentSlide].classList.add('active');
        }, 5000);
    </script>

    <!-- FEATURES SECTION -->
    <section class="features-section">
        <div class="container">
            <h2 class="section-title">Why Choose Us</h2>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-bed"></i>
                    </div>
                    <h3>Luxury Rooms</h3>
                    <p>Modern, clean and comfortable rooms with all amenities for a perfect stay.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-utensils"></i>
                    </div>
                    <h3>Fine Dining</h3>
                    <p>Delicious African & international cuisine prepared by expert chefs.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-concierge-bell"></i>
                    </div>
                    <h3>24/7 Service</h3>
                    <p>We are always available to cater to your needs, day and night.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-wifi"></i>
                    </div>
                    <h3>Free WiFi</h3>
                    <p>High-speed internet access available throughout the hotel.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- QUICK BOOKING -->
    <section class="booking-section">
        <div class="container">
            <h2 class="section-title">Quick Booking</h2>
            <form class="booking-form">
                <div class="form-group">
                    <input type="text" placeholder="Full Name" required>
                </div>
                <div class="form-group">
                    <input type="date" required>
                </div>
                <div class="form-group">
                    <select>
                        <option>Select Room Type</option>
                        <option>Standard Room - 25,000 RWF</option>
                        <option>Deluxe Room - 40,000 RWF</option>
                        <option>Suite - 60,000 RWF</option>
                    </select>
                </div>
                <button type="submit" class="btn-book">Book Now</button>
            </form>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="main-footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-col">
                    <h4>Asante Hotel</h4>
                    <p>Your comfort is our priority. Experience luxury hospitality in Rwanda.</p>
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
    <?php endif; ?>
</body>
</html>