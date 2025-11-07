<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pulse Point Hospital | Your Health, Our Priority</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    :root {
      --primary: #1e88e5;
      --primary-dark: #1565c0;
      --primary-light: #64b5f6;
      --accent: #e53935;
      --light: #f5f9ff;
      --dark: #333;
      --text: #444;
      --shadow: 0 4px 12px rgba(0,0,0,0.1);
      --transition: all 0.3s ease;
    }
    
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }
    
    body {
      font-family: 'Poppins', sans-serif;
      line-height: 1.6;
      color: var(--text);
      background: var(--light);
      overflow-x: hidden;
    }
    
    h1, h2, h3, h4 {
      color: var(--dark);
      font-weight: 600;
      line-height: 1.3;
    }
    
    .container {
      width: 90%;
      max-width: 1200px;
      margin: 0 auto;
      padding: 0 15px;
    }
    
    .btn {
      display: inline-block;
      padding: 12px 28px;
      background: var(--primary);
      color: white;
      border-radius: 50px;
      text-decoration: none;
      font-weight: 500;
      transition: var(--transition);
      border: none;
      cursor: pointer;
      font-size: 1rem;
    }
    
    .btn:hover {
      background: var(--primary-dark);
      transform: translateY(-3px);
      box-shadow: var(--shadow);
    }
    
    .btn-accent {
      background: var(--accent);
    }
    
    .btn-accent:hover {
      background: #c62828;
    }
    
    .btn-outline {
      background: transparent;
      border: 2px solid var(--primary);
      color: var(--primary);
    }
    
    .btn-outline:hover {
      background: var(--primary);
      color: white;
    }
    
    /* Header Styles */
    header {
      background: white;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
      position: sticky;
      top: 0;
      z-index: 1000;
    }
    
    .header-top {
      background: var(--primary-dark);
      color: white;
      padding: 8px 0;
      font-size: 0.9rem;
    }
    
    .header-top .container {
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    
    .emergency-contact {
      display: flex;
      align-items: center;
      gap: 20px;
    }
    
    .emergency-contact a {
      color: white;
      text-decoration: none;
      display: flex;
      align-items: center;
      gap: 5px;
      transition: var(--transition);
    }
    
    .emergency-contact a:hover {
      color: #ffcdd2;
    }
    
    .header-main {
      padding: 15px 0;
    }
    
    .header-main .container {
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    
    .logo {
      display: flex;
      align-items: center;
      gap: 10px;
    }
    
    .logo i {
      color: var(--accent);
      font-size: 2rem;
    }
    
    .logo h1 {
      font-size: 1.8rem;
      color: var(--primary);
      margin: 0;
    }
    
    .logo p {
      font-size: 0.9rem;
      color: var(--text);
      margin: 0;
    }
    
    /* Navigation */
    nav {
      display: flex;
      align-items: center;
      gap: 20px;
    }
    
    .nav-links {
      display: flex;
      list-style: none;
      gap: 25px;
    }
    
    .nav-links a {
      text-decoration: none;
      color: var(--dark);
      font-weight: 500;
      transition: var(--transition);
      position: relative;
    }
    
    .nav-links a:hover, .nav-links a.active {
      color: var(--primary);
    }
    
    .nav-links a::after {
      content: '';
      position: absolute;
      bottom: -5px;
      left: 0;
      width: 0;
      height: 2px;
      background: var(--primary);
      transition: var(--transition);
    }
    
    .nav-links a:hover::after, .nav-links a.active::after {
      width: 100%;
    }
    
    .appointment-btn {
      background: var(--accent);
      color: white;
      padding: 10px 20px;
      border-radius: 50px;
      text-decoration: none;
      font-weight: 500;
      transition: var(--transition);
      display: flex;
      align-items: center;
      gap: 8px;
    }
    
    .appointment-btn:hover {
      background: #c62828;
      transform: translateY(-3px);
      box-shadow: var(--shadow);
    }
    
    .mobile-menu {
      display: none;
      font-size: 1.5rem;
      cursor: pointer;
    }
    
    /* Hero Section */
    .hero {
      background: linear-gradient(rgba(30, 136, 229, 0.85), rgba(21, 101, 192, 0.9)), url('https://images.unsplash.com/photo-1586773860418-d37222d8fce3?auto=format&fit=crop&w=1600&q=80') center/cover;
      color: white;
      padding: 100px 0;
      text-align: center;
    }
    
    .hero-content {
      max-width: 800px;
      margin: 0 auto;
    }
    
    .hero h1 {
      font-size: 3rem;
      margin-bottom: 20px;
      color: white;
    }
    
    .hero p {
      font-size: 1.2rem;
      margin-bottom: 30px;
      opacity: 0.9;
    }
    
    .hero-buttons {
      display: flex;
      gap: 15px;
      justify-content: center;
      flex-wrap: wrap;
    }
    
    /* Features Section */
    .features {
      padding: 80px 0;
      background: white;
    }
    
    .section-title {
      text-align: center;
      margin-bottom: 50px;
    }
    
    .section-title h2 {
      font-size: 2.2rem;
      margin-bottom: 15px;
      position: relative;
      display: inline-block;
    }
    
    .section-title h2::after {
      content: '';
      position: absolute;
      bottom: -10px;
      left: 50%;
      transform: translateX(-50%);
      width: 80px;
      height: 3px;
      background: var(--primary);
    }
    
    .section-title p {
      max-width: 600px;
      margin: 0 auto;
      color: var(--text);
    }
    
    .features-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 30px;
    }
    
    .feature-card {
      background: white;
      border-radius: 10px;
      padding: 30px;
      text-align: center;
      box-shadow: var(--shadow);
      transition: var(--transition);
    }
    
    .feature-card:hover {
      transform: translateY(-10px);
    }
    
    .feature-icon {
      width: 70px;
      height: 70px;
      background: var(--primary-light);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0 auto 20px;
      color: var(--primary);
      font-size: 1.8rem;
    }
    
    .feature-card h3 {
      margin-bottom: 15px;
    }
    
    /* Services Section */
    .services {
      padding: 80px 0;
      background: var(--light);
    }
    
    .services-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: 30px;
    }
    
    .service-card {
      background: white;
      border-radius: 10px;
      overflow: hidden;
      box-shadow: var(--shadow);
      transition: var(--transition);
    }
    
    .service-card:hover {
      transform: translateY(-5px);
    }
    
    .service-img {
      height: 200px;
      background-size: cover;
      background-position: center;
    }
    
    .service-content {
      padding: 25px;
    }
    
    .service-content h3 {
      margin-bottom: 15px;
    }
    
    .service-content p {
      margin-bottom: 20px;
      color: var(--text);
    }
    
    /* Stats Section */
    .stats {
      padding: 80px 0;
      background: linear-gradient(rgba(30, 136, 229, 0.9), rgba(21, 101, 192, 0.9)), url('https://images.unsplash.com/photo-1559757148-5c350d0d3c56?auto=format&fit=crop&w=1600&q=80') center/cover;
      color: white;
      text-align: center;
    }
    
    .stats-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 30px;
    }
    
    .stat-item {
      padding: 20px;
    }
    
    .stat-number {
      font-size: 3rem;
      font-weight: 700;
      margin-bottom: 10px;
    }
    
    .stat-text {
      font-size: 1.1rem;
    }
    
    /* Testimonials */
    .testimonials {
      padding: 80px 0;
      background: white;
    }
    
    .testimonial-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: 30px;
    }
    
    .testimonial-card {
      background: var(--light);
      border-radius: 10px;
      padding: 30px;
      box-shadow: var(--shadow);
    }
    
    .testimonial-text {
      font-style: italic;
      margin-bottom: 20px;
      position: relative;
    }
    
    .testimonial-text::before {
      content: '"';
      font-size: 3rem;
      color: var(--primary-light);
      position: absolute;
      top: -20px;
      left: -10px;
      opacity: 0.5;
    }
    
    .testimonial-author {
      display: flex;
      align-items: center;
      gap: 15px;
    }
    
    .author-avatar {
      width: 50px;
      height: 50px;
      border-radius: 50%;
      background: var(--primary);
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      font-weight: bold;
    }
    
    .author-info h4 {
      margin-bottom: 5px;
    }
    
    .author-info p {
      color: var(--text);
      font-size: 0.9rem;
    }
    
    /* CTA Section */
    .cta {
      padding: 80px 0;
      background: var(--primary);
      color: white;
      text-align: center;
    }
    
    .cta h2 {
      color: white;
      margin-bottom: 20px;
    }
    
    .cta p {
      max-width: 600px;
      margin: 0 auto 30px;
      opacity: 0.9;
    }
    
    /* Footer */
    footer {
      background: var(--dark);
      color: white;
      padding: 60px 0 20px;
    }
    
    .footer-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 40px;
      margin-bottom: 40px;
    }
    
    .footer-col h3 {
      color: white;
      margin-bottom: 20px;
      font-size: 1.2rem;
      position: relative;
      padding-bottom: 10px;
    }
    
    .footer-col h3::after {
      content: '';
      position: absolute;
      bottom: 0;
      left: 0;
      width: 40px;
      height: 2px;
      background: var(--primary);
    }
    
    .footer-links {
      list-style: none;
    }
    
    .footer-links li {
      margin-bottom: 10px;
    }
    
    .footer-links a {
      color: #bbb;
      text-decoration: none;
      transition: var(--transition);
    }
    
    .footer-links a:hover {
      color: white;
      padding-left: 5px;
    }
    
    .contact-info {
      list-style: none;
    }
    
    .contact-info li {
      display: flex;
      align-items: flex-start;
      gap: 10px;
      margin-bottom: 15px;
    }
    
    .contact-info i {
      color: var(--primary);
    }
    
    .social-links {
      display: flex;
      gap: 15px;
      margin-top: 20px;
    }
    
    .social-links a {
      width: 40px;
      height: 40px;
      border-radius: 50%;
      background: rgba(255,255,255,0.1);
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      transition: var(--transition);
    }
    
    .social-links a:hover {
      background: var(--primary);
      transform: translateY(-3px);
    }
    
    .copyright {
      text-align: center;
      padding-top: 20px;
      border-top: 1px solid rgba(255,255,255,0.1);
      color: #bbb;
      font-size: 0.9rem;
    }
    
    /* Responsive Styles */
    @media (max-width: 992px) {
      .nav-links {
        display: none;
      }
      
      .mobile-menu {
        display: block;
      }
      
      .hero h1 {
        font-size: 2.5rem;
      }
    }
    
    @media (max-width: 768px) {
      .hero h1 {
        font-size: 2rem;
      }
      
      .hero p {
        font-size: 1rem;
      }
      
      .section-title h2 {
        font-size: 1.8rem;
      }
      
      .header-top .container {
        flex-direction: column;
        gap: 10px;
        text-align: center;
      }
    }
    
    @media (max-width: 576px) {
      .hero-buttons {
        flex-direction: column;
        align-items: center;
      }
      
      .btn {
        width: 100%;
        max-width: 250px;
      }
      
      .feature-card, .service-card, .testimonial-card {
        padding: 20px;
      }
    }
  </style>
</head>
<body>
  <!-- Header -->
  <header>
    <div class="header-top">
      <div class="container">
        <p><i class="fas fa-clock"></i> Open 24/7 for Emergency Care</p>
        <div class="emergency-contact">
          <a href="tel:+1234567890"><i class="fas fa-phone"></i> Emergency: (123) 456-7890</a>
          <a href="mailto:info@pulsepointhospital.com"><i class="fas fa-envelope"></i> info@pulsepointhospital.com</a>
        </div>
      </div>
    </div>
    
    <div class="header-main">
      <div class="container">
        <div class="logo">
          <i class="fas fa-heartbeat"></i>
          <div>
            <h1>Pulse Point Hospital</h1>
            <p>Your Health, Our Priority</p>
          </div>
        </div>
        
        <nav>
          <ul class="nav-links">
            <li><a href="index" class="active">Home</a></li>
            <li><a href="about">About Us</a></li>
            <li><a href="contact">Contact</a></li>
          </ul>
          <a href="contact" class="appointment-btn"><i class="fas fa-calendar-check"></i> Book Appointment</a>
          <div class="mobile-menu">
            <i class="fas fa-bars"></i>
          </div>
        </nav>
      </div>
    </div>
  </header>

  <!-- Hero Section -->
  <section class="hero">
    <div class="container">
      <div class="hero-content">
        <h1>Modern Care for a Healthier Tomorrow</h1>
        <p>At Pulse Point Hospital, we combine cutting-edge medical technology with compassionate care to provide the best possible outcomes for our patients.</p>
        <div class="hero-buttons">
          <a href="#" class="btn">Our Services</a>
          <a href="#" class="btn btn-outline">Find a Doctor</a>
          <a href="#" class="btn btn-accent">Emergency Care</a>
        </div>
      </div>
    </div>
  </section>

  <!-- Features Section -->
  <section class="features">
    <div class="container">
      <div class="section-title">
        <h2>Why Choose Pulse Point Hospital?</h2>
        <p>We are committed to providing exceptional healthcare with a patient-centered approach</p>
      </div>
      
      <div class="features-grid">
        <div class="feature-card">
          <div class="feature-icon">
            <i class="fas fa-user-md"></i>
          </div>
          <h3>Expert Doctors</h3>
          <p>Our team of board-certified physicians brings years of experience and specialized knowledge.</p>
        </div>
        
        <div class="feature-card">
          <div class="feature-icon">
            <i class="fas fa-procedures"></i>
          </div>
          <h3>Advanced Technology</h3>
          <p>We utilize state-of-the-art medical equipment for accurate diagnosis and effective treatment.</p>
        </div>
        
        <div class="feature-card">
          <div class="feature-icon">
            <i class="fas fa-ambulance"></i>
          </div>
          <h3>24/7 Emergency Care</h3>
          <p>Our emergency department is always open, ready to handle any medical situation at any time.</p>
        </div>
        
        <!-- <div class="feature-card">
          <div class="feature-icon">
            <i class="fas fa-heart"></i>
          </div>
          <h3>Compassionate Care</h3>
          <p>We treat every patient with empathy, respect, and understanding throughout their healing journey.</p>
        </div> -->
      </div>
    </div>
  </section>

  <!-- Services Section -->
  <section class="services">
    <div class="container">
      <div class="section-title">
        <h2>Our Medical Services</h2>
        <p>Comprehensive healthcare services for all your medical needs</p>
      </div>
      
      <div class="services-grid">
        <div class="service-card">
          <div class="service-img" style="background-image: url('https://images.unsplash.com/photo-1551601651-2a8555f1a136?auto=format&fit=crop&w=600&q=80');"></div>
          <div class="service-content">
            <h3>Cardiology</h3>
            <p>Comprehensive heart care with advanced diagnostic and treatment options for all cardiac conditions.</p>
            <a href="#" class="btn btn-outline">Learn More</a>
          </div>
        </div>
        
        <div class="service-card">
          <div class="service-img" style="background-image: url('https://images.unsplash.com/photo-1559757175-0eb30cd8c063?auto=format&fit=crop&w=600&q=80');"></div>
          <div class="service-content">
            <h3>Neurology</h3>
            <p>Expert care for brain and nervous system disorders with cutting-edge technology and treatments.</p>
            <a href="#" class="btn btn-outline">Learn More</a>
          </div>
        </div>
        
        <!-- <div class="service-card">
          <div class="service-img" style="background-image: url('https://images.unsplash.com/photo-1584467735871-8db9ac8d55b4?auto=format&fit=crop&w=600&q=80');"></div>
          <div class="service-content">
            <h3>Orthopedics</h3>
            <p>Comprehensive bone and joint care with surgical and non-surgical treatment options.</p>
            <a href="#" class="btn btn-outline">Learn More</a>
          </div>
        </div> -->
        
        <div class="service-card">
          <div class="service-img" style="background-image: url('https://images.unsplash.com/photo-1584820927498-cfe5211fd8bf?auto=format&fit=crop&w=600&q=80');"></div>
          <div class="service-content">
            <h3>Pediatrics</h3>
            <p>Compassionate care for children from infancy through adolescence with specialized pediatricians.</p>
            <a href="#" class="btn btn-outline">Learn More</a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Stats Section -->
  <section class="stats">
    <div class="container">
      <div class="stats-grid">
        <div class="stat-item">
          <div class="stat-number">50+</div>
          <div class="stat-text">Expert Doctors</div>
        </div>
        
        <div class="stat-item">
          <div class="stat-number">15+</div>
          <div class="stat-text">Medical Departments</div>
        </div>
        
        <div class="stat-item">
          <div class="stat-number">10,000+</div>
          <div class="stat-text">Happy Patients</div>
        </div>
        
        <div class="stat-item">
          <div class="stat-number">24/7</div>
          <div class="stat-text">Emergency Service</div>
        </div>
      </div>
    </div>
  </section>

  <!-- Testimonials Section -->
  <section class="testimonials">
    <div class="container">
      <div class="section-title">
        <h2>What Our Patients Say</h2>
        <p>Read about experiences from our valued patients</p>
      </div>
      
      <div class="testimonial-grid">
        <div class="testimonial-card">
          <div class="testimonial-text">
            The care I received at Pulse Point Hospital was exceptional. Dr. Johnson took the time to explain everything and made me feel comfortable throughout my treatment.
          </div>
          <div class="testimonial-author">
            <div class="author-avatar">RS</div>
            <div class="author-info">
              <h4>Robert Smith</h4>
              <p>Cardiology Patient</p>
            </div>
          </div>
        </div>
        
        <div class="testimonial-card">
          <div class="testimonial-text">
            From the moment I walked in, the staff was friendly and professional. The facilities are clean and modern, and my doctor was knowledgeable and caring.
          </div>
          <div class="testimonial-author">
            <div class="author-avatar">JM</div>
            <div class="author-info">
              <h4>Jennifer Martinez</h4>
              <p>Pediatrics Patient</p>
            </div>
          </div>
        </div>
        
        <div class="testimonial-card">
          <div class="testimonial-text">
            I had a great experience with my knee surgery. Dr. Wilson and his team were amazing. The recovery process was smooth thanks to their excellent post-op care.
          </div>
          <div class="testimonial-author">
            <div class="author-avatar">DT</div>
            <div class="author-info">
              <h4>David Thompson</h4>
              <p>Orthopedics Patient</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- CTA Section -->
  <section class="cta">
    <div class="container">
      <h2>Ready to Take the Next Step Towards Better Health?</h2>
      <p>Schedule an appointment with one of our specialists today and experience the Pulse Point difference.</p>
      <a href="#" class="btn btn-accent">Book an Appointment</a>
    </div>
  </section>

  <!-- Footer -->
  <footer>
    <div class="container">
      <div class="footer-grid">
        <div class="footer-col">
          <h3>Pulse Point Hospital</h3>
          <p>Providing exceptional healthcare with compassion and cutting-edge technology since 2005.</p>
          <div class="social-links">
            <a href="#"><i class="fab fa-facebook-f"></i></a>
            <a href="#"><i class="fab fa-twitter"></i></a>
            <a href="#"><i class="fab fa-instagram"></i></a>
            <a href="#"><i class="fab fa-linkedin-in"></i></a>
          </div>
        </div>
        
        <div class="footer-col">
          <h3>Quick Links</h3>
          <ul class="footer-links">
            <li><a href="index">Home</a></li>
            <li><a href="about">About Us</a></li>
         
            <li><a href="contact">Contact</a></li>
          </ul>
        </div>
        
        <div class="footer-col">
          <h3>Our Services</h3>
          <ul class="footer-links">
            <li><a href="#">Cardiology</a></li>
            <li><a href="#">Neurology</a></li>
            <li><a href="#">Orthopedics</a></li>
            <li><a href="#">Pediatrics</a></li>
            <li><a href="#">Emergency Care</a></li>
            <li><a href="#">Diagnostics</a></li>
          </ul>
        </div>
        
        <div class="footer-col">
          <h3>Contact Us</h3>
          <ul class="contact-info">
            <li>
              <i class="fas fa-map-marker-alt"></i>
              <span>123 Healthcare Avenue, Medical District, City 12345</span>
            </li>
            <li>
              <i class="fas fa-phone"></i>
              <span>+1 (555) 123-4567</span>
            </li>
            <li>
              <i class="fas fa-envelope"></i>
              <span>info@pulsepointhospital.com</span>
            </li>
            <li>
              <i class="fas fa-clock"></i>
              <span>Open 24/7 for Emergency Care</span>
            </li>
          </ul>
        </div>
      </div>
      
      <div class="copyright">
       <p>&copy; {{ date('Y') }} {{ now()->format('h:i A') }} Pulse Point Hospital. All Rights Reserved.</p>

      </div>
    </div>
  </footer>

  <script>
    // Mobile menu toggle
    document.querySelector('.mobile-menu').addEventListener('click', function() {
      const navLinks = document.querySelector('.nav-links');
      navLinks.style.display = navLinks.style.display === 'flex' ? 'none' : 'flex';
    });
    
    // Smooth scrolling for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
      anchor.addEventListener('click', function(e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
          target.scrollIntoView({
            behavior: 'smooth',
            block: 'start'
          });
        }
      });
    });
    
    // Simple animation on scroll
    const observerOptions = {
      threshold: 0.1,
      rootMargin: '0px 0px -50px 0px'
    };
    
    const observer = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.style.opacity = '1';
          entry.target.style.transform = 'translateY(0)';
        }
      });
    }, observerOptions);
    
    // Observe elements for animation
    document.querySelectorAll('.feature-card, .service-card, .testimonial-card').forEach(el => {
      el.style.opacity = '0';
      el.style.transform = 'translateY(20px)';
      el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
      observer.observe(el);
    });
  </script>
</body>
</html>