<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contact Us | Pulse Point Hospital</title>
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
    
    /* Page Header */
    .page-header {
      background: linear-gradient(rgba(30, 136, 229, 0.85), rgba(21, 101, 192, 0.9)), url('https://images.unsplash.com/photo-1586773860418-d37222d8fce3?auto=format&fit=crop&w=1600&q=80') center/cover;
      color: white;
      padding: 100px 0 60px;
      text-align: center;
    }
    
    .page-header h1 {
      font-size: 3rem;
      margin-bottom: 15px;
      color: white;
    }
    
    .breadcrumb {
      display: flex;
      justify-content: center;
      list-style: none;
      gap: 10px;
    }
    
    .breadcrumb a {
      color: rgba(255,255,255,0.8);
      text-decoration: none;
      transition: var(--transition);
    }
    
    .breadcrumb a:hover {
      color: white;
    }
    
    .breadcrumb li:not(:last-child)::after {
      content: '/';
      margin-left: 10px;
      color: rgba(255,255,255,0.8);
    }
    
    /* Contact Section */
    .contact-section {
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
    
    .contact-container {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 50px;
    }
    
    .contact-info {
      display: flex;
      flex-direction: column;
      gap: 30px;
    }
    
    .contact-item {
      display: flex;
      align-items: flex-start;
      gap: 20px;
    }
    
    .contact-icon {
      width: 60px;
      height: 60px;
      background: var(--primary-light);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      color: var(--primary);
      font-size: 1.5rem;
      flex-shrink: 0;
    }
    
    .contact-details h3 {
      margin-bottom: 10px;
    }
    
    .contact-details p {
      margin-bottom: 5px;
    }
    
    .contact-hours {
      margin-top: 10px;
    }
    
    .hours-list {
      list-style: none;
    }
    
    .hours-list li {
      display: flex;
      justify-content: space-between;
      margin-bottom: 5px;
    }
    
    .hours-list .day {
      font-weight: 500;
    }
    
    .hours-list .time {
      color: var(--text);
    }
    
    /* Form Styles */
    .appointment-form {
      background: var(--light);
      padding: 40px;
      border-radius: 10px;
      box-shadow: var(--shadow);
    }
    
    .form-group {
      margin-bottom: 20px;
    }
    
    .form-row {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 15px;
    }
    
    label {
      display: block;
      margin-bottom: 8px;
      font-weight: 500;
      color: var(--dark);
    }
    
    .form-control {
      width: 100%;
      padding: 12px 15px;
      border: 1px solid #ddd;
      border-radius: 8px;
      font-family: 'Poppins', sans-serif;
      font-size: 1rem;
      transition: var(--transition);
    }
    
    .form-control:focus {
      outline: none;
      border-color: var(--primary);
      box-shadow: 0 0 0 3px rgba(30, 136, 229, 0.2);
    }
    
    textarea.form-control {
      resize: vertical;
      min-height: 120px;
    }
    
    .form-submit {
      text-align: center;
      margin-top: 30px;
    }
    
    /* Map Section */
    .map-section {
      padding: 0 0 80px;
    }
    
    .map-container {
      border-radius: 10px;
      overflow: hidden;
      box-shadow: var(--shadow);
      height: 400px;
    }
    
    .map-placeholder {
      height: 100%;
      background: #e2e8f0;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      color: var(--text);
    }
    
    .map-placeholder i {
      font-size: 3rem;
      margin-bottom: 15px;
      color: var(--primary);
    }
    
    /* FAQ Section */
    .faq-section {
      padding: 80px 0;
      background: var(--light);
    }
    
    .faq-container {
      max-width: 800px;
      margin: 0 auto;
    }
    
    .faq-item {
      background: white;
      border-radius: 10px;
      margin-bottom: 15px;
      box-shadow: var(--shadow);
      overflow: hidden;
    }
    
    .faq-question {
      padding: 20px;
      cursor: pointer;
      display: flex;
      justify-content: space-between;
      align-items: center;
      font-weight: 500;
      transition: var(--transition);
    }
    
    .faq-question:hover {
      background: #f8f9fa;
    }
    
    .faq-question i {
      transition: var(--transition);
    }
    
    .faq-answer {
      padding: 0 20px;
      max-height: 0;
      overflow: hidden;
      transition: var(--transition);
    }
    
    .faq-item.active .faq-question {
      background: var(--primary-light);
      color: var(--primary-dark);
    }
    
    .faq-item.active .faq-question i {
      transform: rotate(180deg);
    }
    
    .faq-item.active .faq-answer {
      padding: 0 20px 20px;
      max-height: 500px;
    }
    
    /* Emergency Banner */
    .emergency-banner {
      background: var(--accent);
      color: white;
      padding: 40px 0;
      text-align: center;
    }
    
    .emergency-banner h2 {
      color: white;
      margin-bottom: 15px;
    }
    
    .emergency-banner p {
      margin-bottom: 20px;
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
      
      .page-header h1 {
        font-size: 2.5rem;
      }
      
      .contact-container {
        grid-template-columns: 1fr;
        gap: 40px;
      }
    }
    
    @media (max-width: 768px) {
      .page-header h1 {
        font-size: 2rem;
      }
      
      .section-title h2 {
        font-size: 1.8rem;
      }
      
      .header-top .container {
        flex-direction: column;
        gap: 10px;
        text-align: center;
      }
      
      .form-row {
        grid-template-columns: 1fr;
      }
      
      .appointment-form {
        padding: 30px 25px;
      }
    }
    
    @media (max-width: 576px) {
      .btn {
        width: 100%;
        max-width: 250px;
      }
      
      .contact-item {
        flex-direction: column;
        text-align: center;
        gap: 10px;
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
            <li><a href="index">Home</a></li>
            <li><a href="about">About</a></li>
            <!-- <li><a href="services.html">Services</a></li>
            <li><a href="doctors.html">Doctors</a></li> -->
            <li><a href="contact" class="active">Contact</a></li>
          </ul>
          <!-- <a href="contact" class="appointment-btn"><i class="fas fa-calendar-check"></i>Admin Log In</a> -->
          <div class="mobile-menu">
            <i class="fas fa-bars"></i>
          </div>
        </nav>
      </div>
    </div>
  </header>

  <!-- Page Header -->
  <section class="page-header">
    <div class="container">
      <h1>Contact Us</h1>
      <ul class="breadcrumb">
        <li><a href="index">Home</a></li>
        <li><a href="contact" class="active">Contact</a></li>
      </ul>
    </div>
  </section>

  <!-- Contact Section -->
  <section class="contact-section">
    <div class="container">
      <div class="section-title">
        <h2>Get In Touch</h2>
        <p>We're here to help with all your healthcare needs. Reach out to us through any of the following channels.</p>
      </div>
      
      <div class="contact-container">
        <div class="contact-info">
          <div class="contact-item">
            <div class="contact-icon">
              <i class="fas fa-map-marker-alt"></i>
            </div>
            <div class="contact-details">
              <h3>Our Location</h3>
              <p>123 Healthcare Avenue</p>
              <p>Medical District, City 12345</p>
              <a href="#" class="btn btn-outline" style="margin-top: 10px;">Get Directions</a>
            </div>
          </div>
          
          <div class="contact-item">
            <div class="contact-icon">
              <i class="fas fa-phone"></i>
            </div>
            <div class="contact-details">
              <h3>Phone Numbers</h3>
              <p><strong>Main Line:</strong> (555) 123-4567</p>
              <p><strong>Emergency:</strong> (555) 987-6543</p>
              <p><strong>Appointments:</strong> (555) 456-7890</p>
            </div>
          </div>
          
          <div class="contact-item">
            <div class="contact-icon">
              <i class="fas fa-envelope"></i>
            </div>
            <div class="contact-details">
              <h3>Email Addresses</h3>
              <p><strong>General Inquiries:</strong> info@pulsepoint.com</p>
              <p><strong>Appointments:</strong> appointments@pulsepoint.com</p>
              <p><strong>Emergency:</strong> emergency@pulsepoint.com</p>
            </div>
          </div>
          
          <div class="contact-item">
            <div class="contact-icon">
              <i class="fas fa-clock"></i>
            </div>
            <div class="contact-details">
              <h3>Working Hours</h3>
              <div class="contact-hours">
                <ul class="hours-list">
                  <li><span class="day">Monday - Friday:</span> <span class="time">8:00 AM - 8:00 PM</span></li>
                  <li><span class="day">Saturday:</span> <span class="time">9:00 AM - 5:00 PM</span></li>
                  <li><span class="day">Sunday:</span> <span class="time">10:00 AM - 4:00 PM</span></li>
                  <li><span class="day">Emergency Dept:</span> <span class="time">24/7</span></li>
                </ul>
              </div>
            </div>
          </div>
        </div>
        
        <div class="appointment-form">
          <style>
            .alert {
              padding: 15px;
              margin-bottom: 20px;
              border: 1px solid transparent;
              border-radius: 4px;
            }
            .alert-success {
              color: #155724;
              background-color: #d4edda;
              border-color: #c3e6cb;
            }
            .alert-danger {
              color: #721c24;
              background-color: #f8d7da;
              border-color: #f5c6cb;
            }
          </style>

          @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
          @endif

          @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
          @endif

          @if($errors->any())
            <div class="alert alert-danger">
                <ul style="margin: 0; padding-left: 20px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
          @endif

          <h3 style="margin-bottom: 20px;">Book an Appointment</h3>
          <form id="appointmentForm" method="POST" action="{{ url('/appointments') }}">
            @csrf
            <div class="form-row">
              <div class="form-group">
                <label for="firstName">First Name *</label>
                <input type="text" id="firstName" name="firstName" class="form-control" placeholder="Your first name" required>
              </div>
              <div class="form-group">
                <label for="lastName">Last Name *</label>
                <input type="text" id="lastName" name="lastName" class="form-control" placeholder="Your last name" required>
              </div>
            </div>
            
            <div class="form-row">
              <div class="form-group">
                <label for="email">Email Address *</label>
                <input type="email" id="email" name="email" class="form-control" placeholder="Your email address" required>
              </div>
              <div class="form-group">
                <label for="phone">Phone Number *</label>
                <input type="tel" id="phone" name="phone" class="form-control" placeholder="Your phone number" required>
              </div>
            </div>
            
            <div class="form-group">
              <label for="department">Select Department *</label>
              <select id="department" name="department" class="form-control" required>
                <option value="">Choose a department</option>
                <option>Cardiology</option>
                <option>Neurology</option>
                <option>Orthopedics</option>
                <option>Pediatrics</option>
                <option>Dermatology</option>
                <option>Dental Care</option>
                <option>Emergency Care</option>
                <option>General Medicine</option>
              </select>
            </div>
            
            <div class="form-group">
              <label for="preferredDate">Preferred Date *</label>
              <input type="date" id="preferredDate" name="preferredDate" class="form-control" required>
            </div>
            
            <div class="form-group">
              <label for="message">Additional Information</label>
              <textarea id="message" name="message" class="form-control" placeholder="Describe your symptoms or concerns (optional)"></textarea>
            </div>
            
            <div class="form-submit">
              <button type="submit" class="btn btn-accent">Book Appointment</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </section>

  <!-- Map Section -->
  <!-- <section class="map-section">
    <div class="container">
      <div class="section-title">
        <h2>Find Us</h2>
        <p>Visit our state-of-the-art medical facility located in the heart of the city</p>
      </div>
      
      <div class="map-container">
        <div class="map-placeholder">
          <i class="fas fa-map-marked-alt"></i>
          <h3>Hospital Location Map</h3>
          <p>123 Healthcare Avenue, Medical District, City 12345</p>
        </div>
      </div>
    </div>
  </section> -->

  <!-- FAQ Section -->
  <section class="faq-section">
    <div class="container">
      <div class="section-title">
        <h2>Frequently Asked Questions</h2>
        <p>Quick answers to common questions about our services and facilities</p>
      </div>
      
      <div class="faq-container">
        <div class="faq-item">
          <div class="faq-question">
            <span>How do I schedule an appointment?</span>
            <i class="fas fa-chevron-down"></i>
          </div>
          <div class="faq-answer">
            <p>You can schedule an appointment by calling our appointment desk at (555) 456-7890, using the online form on this page, or visiting our hospital in person. Our staff will help you find a convenient time with the appropriate specialist.</p>
          </div>
        </div>
        
        <div class="faq-item">
          <div class="faq-question">
            <span>What should I bring to my first appointment?</span>
            <i class="fas fa-chevron-down"></i>
          </div>
          <div class="faq-answer">
            <p>Please bring your photo ID, insurance card, list of current medications, and any relevant medical records or test results from previous providers. If you're a new patient, you can download and fill out our patient forms in advance from our website.</p>
          </div>
        </div>
        
        <div class="faq-item">
          <div class="faq-question">
            <span>Do you accept my insurance?</span>
            <i class="fas fa-chevron-down"></i>
          </div>
          <div class="faq-answer">
            <p>Pulse Point Hospital accepts most major insurance plans. We recommend contacting our billing department at (555) 123-4567 ext. 2 to verify your specific coverage before your visit. We also offer flexible payment plans for patients without insurance.</p>
          </div>
        </div>
        
        <div class="faq-item">
          <div class="faq-question">
            <span>What are your visiting hours?</span>
            <i class="fas fa-chevron-down"></i>
          </div>
          <div class="faq-answer">
            <p>General visiting hours are from 10:00 AM to 8:00 PM daily. For ICU and critical care units, visiting is limited to immediate family members for 15-minute intervals. Please check with the nursing station for specific unit policies. Emergency department visitors may have different restrictions based on patient condition.</p>
          </div>
        </div>
        
        <div class="faq-item">
          <div class="faq-question">
            <span>How do I get my medical records?</span>
            <i class="fas fa-chevron-down"></i>
          </div>
          <div class="faq-answer">
            <p>Medical records can be requested through our Health Information Management department. You'll need to complete an authorization form, available at our front desk or on our website. Please allow 5-7 business days for processing. There may be fees for extensive record copies.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Emergency Banner -->
  <section class="emergency-banner">
    <div class="container">
      <h2>Need Immediate Medical Attention?</h2>
      <p>Our emergency department is open 24/7 for urgent medical needs</p>
      <a href="tel:911" class="btn" style="background: white; color: var(--accent);">Call Emergency: (555) 987-6543</a>
    </div>
  </section>

  <!-- Footer -->
  <footer>
    <div class="container">
      <div class="footer-grid">
        <div class="footer-col">
          <h3>Pulse Point Hospital</h3>
          <p>Providing exceptional healthcare with compassion and cutting-edge technology since 2010.</p>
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
            <!-- <li><a href="services.html">Services</a></li>
            <li><a href="doctors.html">Doctors</a></li> -->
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
    
    // FAQ accordion functionality
    document.querySelectorAll('.faq-question').forEach(question => {
      question.addEventListener('click', () => {
        const item = question.parentNode;
        item.classList.toggle('active');
      });
    });
    
    // Set minimum date for appointment to today
    const today = new Date().toISOString().split('T')[0];
    document.getElementById('preferredDate').setAttribute('min', today);
    
    // Add some visual feedback for form inputs
    document.querySelectorAll('.form-control').forEach(input => {
      input.addEventListener('focus', function() {
        this.style.borderColor = 'var(--primary)';
        this.style.boxShadow = '0 0 0 3px rgba(30, 136, 229, 0.2)';
      });
      
      input.addEventListener('blur', function() {
        this.style.borderColor = '#ddd';
        this.style.boxShadow = 'none';
      });
    });

    // Form submission
    document.getElementById('appointmentForm').addEventListener('submit', function(e) {
      // Form is already set to submit directly to /appointments
      // We'll just add client-side validation here
      const requiredFields = ['firstName', 'lastName', 'email', 'phone', 'department', 'preferredDate'];
      let isValid = true;
      
      requiredFields.forEach(field => {
        const input = document.getElementById(field);
        if (!input.value.trim()) {
          input.style.borderColor = 'red';
          isValid = false;
        }
      });

      if (!isValid) {
        e.preventDefault();
        alert('Please fill in all required fields');
      }
    });
  </script>
</body>
</html>