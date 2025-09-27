<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SD Interiors</title>
    <link rel="stylesheet" href="index.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://kit.fontawesome.com/f5062340fd.js" crossorigin="anonymous"></script>

</head>
<body>
    
    <!-- Navigation Bar -->
    <nav class="nav">
        <div class="logo">
            <span class="sd">SD</span>
            <span class="interiors">Interiors</span>
        </div>
        <div class="main_list">
            <ul>
                <li><a href="#home">Home</a></li>
                <li><a href="#about">About</a></li>
                <li><a href="#portfolio">Portfolio</a></li>
                <li><a href="#services">Services</a></li>
                <li><a href="#contact">Contact</a></li>
                <li><a href="login.html"><i class="fa-solid fa-user"></i></a></li>
            </ul>
        </div>
    </nav>

    <!-- Home Section -->
    <section id="home" class="home-section">
        <div class="home-content">
            <div class="logo-container">
                <div class="logo">
                    <span class="sd">SD</span>
                    <span class="interiors">Interiors</span>
                </div>
            </div>
            <h1>Transform Your Space</h1>
            <p>Discover the art of interior design with our expert team. Create spaces that inspire and reflect your style.</p>
            <a href="#portfolio" class="cta-button">View Our Work</a>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="about-section reveal">
        <div class="container">
            <div class="row justify-content-center text-center">
                <div class="col-lg-8">
                    <h2>About SD Interiors</h2>
                    <p class="about-text">At SD Interior, we believe every space has a soul. Our mission is to bring out its personality through elegant, functional, and inspiring designs.</p>
                    <ul class="about-list">
                        <li>✔ Residential & Commercial Design</li>
                        <li>✔ Modular Furniture & 3D Layouts</li>
                        <li>✔ Customized Themes & Smart Space Solutions</li>
                    </ul>
                    <a href="#contact" class="cta-button">Contact Us</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Portfolio Section -->
    <section id="portfolio" class="portfolio-section">
        <h2>Our Portfolio</h2>
        <div class="portfolio-grid">
            <!-- Portfolio Item 1 -->
            <div class="portfolio-item">
                <img src="imgs/project1.jpg" alt="Project 1" class="portfolio-image">
                <div class="portfolio-overlay">
                    <h3>Modern Living Room</h3>
                    <p>Elegant design with minimalist aesthetics.</p>
                    <button class="view-button" onclick="openModal('imgs/project1.jpg')">View</button>
                </div>
            </div>
            <!-- Portfolio Item 2 -->
            <div class="portfolio-item">
                <img src="imgs/project2.jpg" alt="Project 2" class="portfolio-image">
                <div class="portfolio-overlay">
                    <h3>Luxury Bedroom</h3>
                    <p>Warm tones and cozy textures.</p>
                    <button class="view-button" onclick="openModal('imgs/project2.jpg')">View</button>
                </div>
            </div>

             <!-- Portfolio Item 3 -->
             <div class="portfolio-item">
              <img src="imgs/project3.jpg" alt="Project 3" class="portfolio-image">
              <div class="portfolio-overlay">
                  <h3>Luxury Bedroom</h3>
                  <p>Warm tones and cozy textures.</p>
                  <button class="view-button" onclick="openModal('imgs/project3.jpg')">View</button>
              </div>
          </div>

           <!-- Portfolio Item 4 -->
           <div class="portfolio-item">
            <img src="imgs/project4.jpg" alt="Project 2" class="portfolio-image">
            <div class="portfolio-overlay">
                <h3>Luxury Bedroom</h3>
                <p>Warm tones and cozy textures.</p>
                <button class="view-button" onclick="openModal('imgs/project4.jpg')">View</button>
            </div>
        </div>
        </div>
    </section>

    <!-- Image Modal -->
    <div id="imageModal" class="modal">
        <span class="close" onclick="closeModal()">&times;</span>
        <img class="modal-content" id="modalImage">
    </div>

<!--Services Section-->
    <section id="services" class="services-section">
    <div class="services-container">
      <h2>Design Your Space</h2>
      <p>Fill the form below to get started with your dream interior design</p>

      <form id="designForm" class="design-form" action="submit.php" method="POST">
        <!-- Personal Information -->
        <div class="form-group">
          <label for="name">Full Name:</label>
          <input type="text" id="name" name="name">
          <small class="error-message" id="name-error"></small>
        </div>

        <div class="form-group">
          <label for="address">Address:</label>
          <input type="text" id="address" name="address">
        </div>

        <div class="form-group">
          <label for="phone">Phone Number:</label>
          <input type="text" id="phone" name="phone">
          <small class="error-message" id="phone-error"></small>
        </div>

        <div class="form-group">
          <label for="area">Total Area (sq. meters):</label>
          <input type="text" id="area" name="area">
          <small class="error-message" id="area-error"></small>
        </div>

        <!-- Property Type Selection -->
        <div class="form-group">
          <fieldset>
            <legend>Select Property Type:</legend>
            <label><input type="radio" name="property-type" value="residential"> Residential</label>
            <label><input type="radio" name="property-type" value="commercial"> Commercial</label>
          </fieldset>
          <small class="error-message" id="property-error"></small>
        </div>

        <!-- Design Preferences -->
        <div class="form-group">
          <fieldset>
            <legend>Select Spaces to Design:</legend>

            <!-- Residential Options -->
            <div class="checkbox-group" id="residential-options" style="display: none;">
              <label><input type="checkbox" name="design-areas[]" value="kitchen"> Kitchen</label>
              <label><input type="checkbox" name="design-areas[]" value="living-room"> Living Room</label>
              <label><input type="checkbox" name="design-areas[]" value="bedroom"> Bedroom</label>
              <label><input type="checkbox" name="design-areas[]" value="master-bedroom"> Master Bedroom</label>
              <label><input type="checkbox" name="design-areas[]" value="washroom"> Washroom</label>
              <label><input type="checkbox" name="design-areas[]" value="complete-house"> Complete House</label>
              <label><input type="checkbox" name="design-areas[]" value="courtyard"> Courtyard/Backyard</label>
            </div>

            <!-- Commercial Options -->
            <div class="checkbox-group" id="commercial-options" style="display: none;">
              <label><input type="checkbox" name="design-areas[]" value="office"> Office</label>
              <label><input type="checkbox" name="design-areas[]" value="restaurant"> Restaurant</label>
              <label><input type="checkbox" name="design-areas[]" value="retail-store"> Retail Store</label>
              <label><input type="checkbox" name="design-areas[]" value="hotel"> Hotel</label>
            </div>
          </fieldset>
        </div>

        <!-- Additional Notes -->
        <div class="form-group">
          <label for="notes">Additional Requirements:</label>
          <textarea id="notes" name="notes" rows="4"></textarea>
        </div>

        <button type="submit" class="submit-btn">Submit Requirements</button>
      </form>
    </div>
  </section>



    <!-- Contact Section -->
    <section id="contact" class="contact-section reveal">
        <div class="container">
            <h2>Contact Us</h2>
            <div class="contact-content">
                <div class="contact-info">
                    <p>Email: contact@sdinteriors.com</p>
                    <p>Phone: +1 (555) 123-4567</p>
                    <p>Address: 123 Design Street, Creative City</p>
                </div>
                <form class="contact-form" action="send_mail.php" method="POST">
                    <input type="text" name="name" placeholder="Name" required>
                    <input type="email" name="email" placeholder="Email" required>
                    <textarea name="message" placeholder="Message" required></textarea>
                    <button type="submit" class="cta-button">Send Message</button>
                </form>
            </div>
        </div>
    </section>    
    

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-content">
            <div class="footer-section about">
                <h3>SD Interiors</h3>
                <p>Transforming spaces into personalized sanctuaries. Let us bring your vision to life with expert interior design solutions.</p>
            </div>
            <div class="footer-section links">
                <h3>Quick Links</h3>
                <ul>
                    <li><a href="#home">Home</a></li>
                    <li><a href="#about">About</a></li>
                    <li><a href="#portfolio">Portfolio</a></li>
                    <li><a href="#services">Services</a></li>
                    <li><a href="#contact">Contact</a></li>
                </ul>
            </div>
            <div class="footer-section social">
                <h3>Follow Us</h3>
                <div class="social-icons">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                    <a href="#"><i class="fab fa-pinterest-p"></i></a>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2025 SD Interiors. All rights reserved.</p>
        </div>
    </footer>


    <script src="index.js"></script>
    <script src ="chat.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>