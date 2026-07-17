<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>


<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vehicle Rental System</title>
    <link rel="stylesheet" href="css/styles.css">
    <style>

body {
            /* Home page background (local image) + professional dark overlay for readability */
            background-image: 
                linear-gradient(
                    rgba(0, 0, 0, 0.70),
                    rgba(0, 0, 0, 0.45)
                ),
                url('one.jpg');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
        }
        .main-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 0;
            margin-bottom: 1rem;
        }
        .main-nav {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        .main-nav a {
            text-decoration: none;
            color: #334155;
            font-weight: 500;
        }
    </style>
</head>
<body>
    <div class="page-shell">
        <header class="main-header">
            <a href="/" class="brand-header" style="text-decoration: none;">
                <div class="brand-logo">VR</div>
                <h3>Vehicle Rental</h3>
            </a>
            <nav class="main-nav">
                <a href="authentication/login.php">Login</a>
                <a href="authentication/customer_register.php" class="btn btn-secondary" style="padding: 8px 16px;">Create Account</a>
            </nav>
        </header>

        <section class="hero-card hero-feature">
            <div class="hero-copy">
                <span class="badge">Premium vehicle rentals</span>
                <h1>Drive your next experience with confidence.</h1>
                <p>Book premium vehicles, track rentals, and manage every detail from one elegant platform built for speed and simplicity.</p>
                <div class="hero-actions">
                    <a class="btn btn-primary" href="vehicles.php">View Vehicles</a>
                </div>
                <div class="hero-stats">
                    <div class="stat-pill">
                        <strong>24/7</strong>
                        <span>Flexible access</span>
                    </div>
                    <div class="stat-pill">
                        <strong>100%</strong>
                        <span>Online booking</span>
                    </div>
                    <div class="stat-pill">
                        <strong>Fast</strong>
                        <span>Quick approvals</span>
                    </div>
                </div>
            </div>

            <div class="hero-preview">
                <div class="preview-highlight">
                    <p>From booking to return, everything feels smooth, clear, and modern.</p>
                </div>
            </div>
        </section>

        <section class="features-grid">
            <article class="feature-card">
                <h3>⚡ Fast Booking</h3>
                <p>Reserve the right vehicle in minutes with a streamlined process.</p>
            </article>
            <article class="feature-card">
                <h3>🚘 Flexible Rentals</h3>
                <p>Choose pickup and return dates with full control over your trip.</p>
            </article>
            <article class="feature-card">
                <h3>💳 Secure Payments</h3>
                <p>Track payments clearly and keep your rental history organized.</p>
            </article>
            <article class="feature-card">
                <h3>🛠️ Smart Management</h3>
                <p>Admins can manage vehicles, maintenance, and bookings from one place.</p>
            </article>
        </section>

        <section class="showcase-card">
            <div>
                <span class="badge">Why it feels premium</span>
                <h2>Designed for a clean, modern rental experience.</h2>
                <p>Every section is built to feel welcoming, efficient, and easy to navigate from the very first screen.</p>
            </div>
            <div class="showcase-points">
                <div class="point">Elegant interface</div>
                <div class="point">Responsive layout</div>
                <div class="point">Simple navigation</div>
            </div>
        </section>

        <section class="about-section">
            <div class="about-card">
                <span class="badge">About us</span>
                <h2>We make vehicle rental simple, fast, and dependable.</h2>
                <p>Our platform helps customers discover available vehicles, book with ease, and manage rentals smoothly while giving admins the tools to oversee operations efficiently.</p>
            </div>
        </section>

        <section style="margin-top: 20px;">
            <div class="contact-card">
                <h3>Contact Us</h3>
                <p>Have questions or need support? Feel free to reach out to our team.</p>
                <ul style="margin-top: 12px;">
                    <li><strong>Email:</strong> support@vehiclerental.com</li>
                    <li><strong>Phone:</strong> +255 712 345 678</li>
                </ul>
            </div>
        </section>
    </div>
</body>
</html>