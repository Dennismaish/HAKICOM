<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hakicom Networks - Affordable Reliable Internet</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&family=Merriweather:wght@700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="style.css">
</head>

<body>
    <button id="menuToggle" onclick="toggleSidebar()">☰</button>
    <!-- Sidebar Navigation -->
    <div class="sidebar" id="sidebar">

        <div class="logo">
            <img src="images/logo.png" alt="Hakicom Networks">
            <span>Hakicom Networks</span>
        </div>

        <nav>
            <ul>
                <li><a href="#home"><i class="fas fa-home"></i> Home</a></li>
                <li><a href="#about"><i class="fas fa-info-circle"></i> About Us</a></li>
                <li><a href="#services"><i class="fas fa-cogs"></i> Services</a></li>
                <li><a href="#packages"><i class="fas fa-tags"></i> Packages</a></li>
                <li><a href="#contact"><i class="fas fa-envelope"></i> Contact</a></li>
            </ul>
        </nav>
        <div class="social-links">
            <a href="#"><i class="fab fa-facebook"></i></a>
            <a href="#"><i class="fab fa-twitter"></i></a>
            <a href="#"><i class="fab fa-instagram"></i></a>
            <a href="#"><i class="fab fa-linkedin"></i></a>
        </div>
    </div>


    <!-- Main Content -->
    <div class="main-content">
        <!-- Mobile Header -->
        <header class="mobile-header">
            <button class="menu-toggle">
                <i class="fas fa-bars"></i>
            </button>
            <div class="mobile-logo">
                <img src="images/logo.png" alt="Hakicom Networks">
            </div>
        </header>

        <!-- Hero Section -->
        <section id="home" class="hero">
            <div class="hero-content">
                <h1 class="animate__animated animate__fadeInDown">Affordable Reliable Internet</h1>
                <p class="animate__animated animate__fadeInUp">Experience lightning-fast fiber optic connectivity for your home or business</p>
                <a href="#packages" class="btn animate__animated animate__fadeInUp">View Packages</a>
            </div>
        </section>

        <!-- About Section -->
        <section id="about" class="about section-padding">
            <div class="section-header">
                <h2>About Us</h2>
                <div class="underline"></div>
            </div>
            <div class="about-content">
                <div class="about-text animate__animated animate__fadeInLeft">
                    <p>We are a turnkey solutions provider...</p>
                    <p>Hakicom Networks is a leading provider of full turnkey FTTH network build solutions. With decades of experience in planning, designing, and building fibre optic infrastructure, we have established ourselves as a trusted partner in the industry.</p>
                    <p>Our team of experts has a proven track record of delivering successful projects, and we are committed to providing transparent, reliable and professional services to our clients.</p>
                    <p>At Hakicom Networks, we believe in the importance of integrity and safety, and we strive to uphold these values in all aspects of our business. With our unparalleled expertise and unwavering commitment to excellence, we are dedicated to delivering the best internet experience.</p>
                </div>
                <div class="about-image animate__animated animate__fadeInRight">
                    <img src="about.jpg" alt="Fiber Optic Network">
                </div>
            </div>
        </section>

        <!-- Services Section -->
        <section id="services" class="services section-padding">
            <div class="section-header">
                <h2>Our Services</h2>
                <div class="underline"></div>
            </div>
            <div class="services-grid">
                <div class="service-card animate__animated animate__fadeInUp">
                    <div class="service-icon">
                        <i class="fas fa-map-marked-alt"></i>
                    </div>
                    <h3>Survey, Plan and Design</h3>
                    <img src="survey.jpg" alt="Network Design">
                    <p>Our team of experts will survey, plan, and design your fiber optic network to meet your specific requirements, ensuring a seamless experience for your customers.</p>
                </div>
                <div class="service-card animate__animated animate__fadeInUp" style="animation-delay: 0.2s;">
                    <div class="service-icon">
                        <i class="fas fa-network-wired"></i>
                    </div>
                    <h3>Cabling, Splicing and Testing</h3>
                    <img src="cable.jpg" alt="Cable Splicing">
                    <p>Our specialist team will handle the cabling, splicing, and testing of your full fibre network to ensure it is up and running efficiently.</p>
                </div>
                <div class="service-card animate__animated animate__fadeInUp" style="animation-delay: 0.4s;">
                    <div class="service-icon">
                        <i class="fas fa-truck-pickup"></i>
                    </div>
                    <h3>Civils</h3>
                    <img src="civil.jpg" alt="Civil Works">
                    <p>From blockage clearances to new track excavation and duct laying, our team has the skills and expertise needed to get the job done right-first time.</p>
                </div>
            </div>
        </section>

        <!-- Packages Section -->
        <section id="packages" class="packages section-padding">
            <div class="section-header">
                <h2>Our Packages</h2>
                <div class="underline"></div>
            </div>
            <div class="package-grid">
                <div class="package-card">
                    <h3>8 Mbps</h3>
                    <div class="price">Ksh 2,000<span>/month</span></div>
                    <ul>
                        <li>High-speed internet</li>
                        <li>Unlimited data</li>
                        <li>24/7 support</li>
                    </ul>
                    <a href="#contact" class="btn">Get Started</a>
                </div>
                <div class="package-card popular">
                    <div class="popular-badge">Most Popular</div>
                    <h3>10 Mbps</h3>
                    <div class="price">Ksh 3,000<span>/month</span></div>
                    <ul>
                        <li>Faster browsing</li>
                        <li>Unlimited data</li>
                        <li>Priority support</li>
                        <li>Free installation</li>
                    </ul>
                    <a href="#contact" class="btn">Get Started</a>
                </div>
                <div class="package-card">
                    <h3>20 Mbps</h3>
                    <div class="price">Ksh 4,000<span>/month</span></div>
                    <ul>
                        <li>Ultra-fast speeds</li>
                        <li>Unlimited data</li>
                        <li>Premium support</li>
                        <li>Free installation</li>
                        <li>Free router</li>
                    </ul>
                    <a href="#contact" class="btn">Get Started</a>
                </div>
            </div>
            <div class="package-options">
                <h3>More Options</h3>
                <div class="options-grid">
                    <div class="option">
                        <span>8 Mbps - 2 Months</span>
                        <span>Ksh 2,999</span>
                    </div>
                    <div class="option">
                        <span>8 Mbps - 3 Months</span>
                        <span>Ksh 4,500</span>
                    </div>
                    <div class="option">
                        <span>9 Mbps - 1 Month</span>
                        <span>Ksh 2,300</span>
                    </div>
                    <div class="option">
                        <span>10 Mbps - 2 Months</span>
                        <span>Ksh 3,999</span>
                    </div>
                    <div class="option">
                        <span>10 Mbps - 3 Months</span>
                        <span>Ksh 6,000</span>
                    </div>
                    <div class="option">
                        <span>20 Mbps - 2 Months</span>
                        <span>Ksh 8,000</span>
                    </div>
                    <div class="option">
                        <span>20 Mbps - 3 Months</span>
                        <span>Ksh 10,500</span>
                    </div>
                </div>
            </div>
        </section>

        <!-- Contact Section -->
        <section id="contact" class="contact section-padding">
            <div class="section-header">
                <h2>Contact Us</h2>
                <div class="underline"></div>
            </div>
            <div class="contact-container">
                <div class="contact-info animate__animated animate__fadeInLeft">
                    <h3>Get in Touch</h3>
                    <div class="info-item">
                        <i class="fas fa-phone"></i>
                        <span>0743 195 540</span>
                    </div>
                    <div class="info-item">
                        <i class="fas fa-envelope"></i>
                        <span>info@hakicomnetworks.com</span>
                    </div>
                    <div class="info-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <span>Nairobi, Kenya</span>
                    </div>
                    <div class="social-contact">
                        <a href="#"><i class="fab fa-facebook"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-linkedin"></i></a>
                    </div>
                </div>
                <form class="contact-form animate__animated animate__fadeInRight" action="contact.php" method="POST">
                    <div class="form-group">
                        <input type="text" name="name" placeholder="Your Name" required>
                    </div>
                    <div class="form-group">
                        <input type="email" name="email" placeholder="Your Email" required>
                    </div>
                    <div class="form-group">
                        <input type="tel" name="phone" placeholder="Your Phone">
                    </div>
                    <div class="form-group">
                        <select name="service" required>
                            <option value="">Select Service</option>
                            <option value="new_connection">New Connection</option>
                            <option value="survey_design">Survey & Design</option>
                            <option value="cabling">Cabling & Splicing</option>
                            <option value="civil_works">Civil Works</option>
                            <option value="support">Technical Support</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <textarea name="message" placeholder="Your Message" required></textarea>
                    </div>
                    <button type="submit" class="btn">Send Message</button>
                </form>
            </div>
        </section>

        <!-- Footer -->
        <footer>
            <div class="footer-content">
                <div class="footer-logo">
                    <img src="images/logo.png" alt="Hakicom Networks">
                    <h3>Hakicom Networks</h3>
                    <p>Affordable Reliable Internet</p>
                </div>
                <div class="footer-links">
                    <h3>Quick Links</h3>
                    <ul>
                        <li><a href="#home">Home</a></li>
                        <li><a href="#about">About</a></li>
                        <li><a href="#services">Services</a></li>
                        <li><a href="#packages">Packages</a></li>
                        <li><a href="#contact">Contact</a></li>
                    </ul>
                </div>
                <div class="footer-contact">
                    <h3>Contact Info</h3>
                    <p><i class="fas fa-phone"></i> 0743 195 540</p>
                    <p><i class="fas fa-envelope"></i> info@hakicomnetworks.com</p>
                    <p><i class="fas fa-map-marker-alt"></i> Nairobi, Kenya</p>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2025 Hakicom Networks. All Rights Reserved.</p>
            </div>
        </footer>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="script.js"></script>
</body>

</html>