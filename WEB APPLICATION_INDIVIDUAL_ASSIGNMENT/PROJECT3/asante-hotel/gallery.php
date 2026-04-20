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
    <title>Gallery - Asante Hotel</title>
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
                <li><a href="order.php"><i class="fas fa-shopping-cart"></i> Order</a></li>
                <li><a href="gallery.php" class="active"><i class="fas fa-images"></i> Gallery</a></li>
                <li><a href="contact.php"><i class="fas fa-envelope"></i> Contact</a></li>
                <li><a href="logout.php" class="btn-logout"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            </ul>
            <div class="nav-toggle">
                <i class="fas fa-bars"></i>
            </div>
        </div>
    </nav>

    <!-- Gallery Section -->
    <section class="gallery-section">
        <h2 class="section-title">Our Gallery</h2>
        <p class="gallery-subtitle">Experience the elegance of Asante Hotel through our collection</p>
        
        <div class="gallery-categories">
            <button class="gallery-category active">All</button>
            <button class="gallery-category">Rooms</button>
            <button class="gallery-category">Dining</button>
            <button class="gallery-category">Ambiance</button>
        </div>
        
        <div class="gallery-grid">
            <div class="gallery-item">
                <img src="hotel1.jpg" alt="Luxury Suite">
                <div class="gallery-overlay">
                    <h3>Luxury Suite</h3>
                    <p>Premium accommodation with city view</p>
                </div>
                <div class="gallery-icon">
                    <i class="fas fa-expand"></i>
                </div>
            </div>
            <div class="gallery-item">
                <img src="hotel2.jpg" alt="Deluxe Room">
                <div class="gallery-overlay">
                    <h3>Deluxe Room</h3>
                    <p>Comfort and style combined</p>
                </div>
                <div class="gallery-icon">
                    <i class="fas fa-expand"></i>
                </div>
            </div>
            <div class="gallery-item">
                <img src="hotel3.jpg" alt="Executive Lounge">
                <div class="gallery-overlay">
                    <h3>Executive Lounge</h3>
                    <p>Relax in premium comfort</p>
                </div>
                <div class="gallery-icon">
                    <i class="fas fa-expand"></i>
                </div>
            </div>
            <div class="gallery-item">
                <img src="food1.jpg" alt="Grilled Chicken">
                <div class="gallery-overlay">
                    <h3>Grilled Chicken</h3>
                    <p>Chef's special signature dish</p>
                </div>
                <div class="gallery-icon">
                    <i class="fas fa-expand"></i>
                </div>
            </div>
            <div class="gallery-item">
                <img src="food2.jpg" alt="Beef Burger">
                <div class="gallery-overlay">
                    <h3>Beef Burger</h3>
                    <p>Premium quality ingredients</p>
                </div>
                <div class="gallery-icon">
                    <i class="fas fa-expand"></i>
                </div>
            </div>
            <div class="gallery-item">
                <img src="food3.jpg" alt="Pilau">
                <div class="gallery-overlay">
                    <h3>Traditional Pilau</h3>
                    <p>Authentic local flavor</p>
                </div>
                <div class="gallery-icon">
                    <i class="fas fa-expand"></i>
                </div>
            </div>
            <div class="gallery-item">
                <img src="drink1.jpg" alt="Fresh Juice">
                <div class="gallery-overlay">
                    <h3>Fresh Juice</h3>
                    <p>Natural and refreshing</p>
                </div>
                <div class="gallery-icon">
                    <i class="fas fa-expand"></i>
                </div>
            </div>
            <div class="gallery-item">
                <img src="drink2.jpg" alt="Premium Coffee">
                <div class="gallery-overlay">
                    <h3>Premium Coffee</h3>
                    <p>Artisan roasted beans</p>
                </div>
                <div class="gallery-icon">
                    <i class="fas fa-expand"></i>
                </div>
            </div>
        </div>
    </section>

    <!-- Lightbox -->
    <div class="gallery-lightbox" id="galleryLightbox">
        <div class="lightbox-content">
            <button class="lightbox-close" onclick="closeLightbox()">
                <i class="fas fa-times"></i>
            </button>
            <img id="lightboxImg" src="" alt="">
        </div>
    </div>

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
    <script>
        // Gallery Lightbox
        const galleryItems = document.querySelectorAll('.gallery-item');
        const lightbox = document.getElementById('galleryLightbox');
        const lightboxImg = document.getElementById('lightboxImg');

        galleryItems.forEach(item => {
            item.addEventListener('click', () => {
                const img = item.querySelector('img');
                lightboxImg.src = img.src;
                lightbox.classList.add('active');
            });
        });

        function closeLightbox() {
            lightbox.classList.remove('active');
        }

        lightbox.addEventListener('click', (e) => {
            if (e.target === lightbox) {
                closeLightbox();
            }
        });

        // Category Filter
        const categories = document.querySelectorAll('.gallery-category');
        categories.forEach(cat => {
            cat.addEventListener('click', () => {
                categories.forEach(c => c.classList.remove('active'));
                cat.classList.add('active');
            });
        });
    </script>
</body>
</html>