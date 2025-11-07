<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>About Us | Pulse Point Hospital</title>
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
      background: linear-gradient(rgba(30, 136, 229, 0.85), rgba(21, 101, 192, 0.9)), url('https://images.unsplash.com/photo-1551601651-2a8555f1a136?auto=format&fit=crop&w=1600&q=80') center/cover;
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
    
    /* About Intro */
    .about-intro {
      padding: 80px 0;
      background: white;
    }
    
    .about-content {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 50px;
      align-items: center;
    }
    
    .about-text h2 {
      font-size: 2.2rem;
      margin-bottom: 20px;
      position: relative;
    }
    
    .about-text h2::after {
      content: '';
      position: absolute;
      bottom: -10px;
      left: 0;
      width: 80px;
      height: 3px;
      background: var(--primary);
    }
    
    .about-text p {
      margin-bottom: 20px;
    }
    
    .about-image {
      border-radius: 10px;
      overflow: hidden;
      box-shadow: var(--shadow);
    }
    
    .about-image img {
      width: 100%;
      height: auto;
      display: block;
    }
    
    /* Mission Vision */
    .mission-vision {
      padding: 80px 0;
      background: var(--light);
    }
    
    .mv-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 40px;
    }
    
    .mv-card {
      background: white;
      padding: 40px;
      border-radius: 10px;
      box-shadow: var(--shadow);
      text-align: center;
      transition: var(--transition);
    }
    
    .mv-card:hover {
      transform: translateY(-10px);
    }
    
    .mv-icon {
      width: 80px;
      height: 80px;
      background: var(--primary-light);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0 auto 20px;
      color: var(--primary);
      font-size: 2rem;
    }
    
    .mv-card h3 {
      margin-bottom: 15px;
    }
    
    /* Values Section */
    .values {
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
    
    .values-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 30px;
    }
    
    .value-card {
      background: white;
      border-radius: 10px;
      padding: 30px;
      text-align: center;
      box-shadow: var(--shadow);
      transition: var(--transition);
      border-top: 4px solid var(--primary);
    }
    
    .value-card:hover {
      transform: translateY(-10px);
    }
    
    .value-icon {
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
    
    .value-card h3 {
      margin-bottom: 15px;
    }
    
    /* Timeline */
    .timeline {
      padding: 80px 0;
      background: var(--light);
    }
    
    .timeline-container {
      max-width: 800px;
      margin: 0 auto;
      position: relative;
    }
    
    .timeline-container::before {
      content: '';
      position: absolute;
      top: 0;
      bottom: 0;
      left: 50%;
      width: 4px;
      background: var(--primary);
      transform: translateX(-50%);
    }
    
    .timeline-item {
      padding: 20px 0;
      position: relative;
      width: 50%;
    }
    
    .timeline-item:nth-child(odd) {
      left: 0;
      padding-right: 40px;
      text-align: right;
    }
    
    .timeline-item:nth-child(even) {
      left: 50%;
      padding-left: 40px;
    }
    
    .timeline-dot {
      width: 20px;
      height: 20px;
      background: var(--primary);
      border-radius: 50%;
      position: absolute;
      top: 30px;
      z-index: 1;
    }
    
    .timeline-item:nth-child(odd) .timeline-dot {
      right: -10px;
    }
    
    .timeline-item:nth-child(even) .timeline-dot {
      left: -10px;
    }
    
    .timeline-content {
      background: white;
      padding: 20px;
      border-radius: 10px;
      box-shadow: var(--shadow);
    }
    
    .timeline-year {
      font-weight: 700;
      color: var(--primary);
      margin-bottom: 10px;
    }
    
    /* Team Section */
    .team {
      padding: 80px 0;
      background: white;
    }
    
    .team-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 30px;
    }
    
    .team-card {
      background: white;
      border-radius: 10px;
      overflow: hidden;
      box-shadow: var(--shadow);
      transition: var(--transition);
      text-align: center;
    }
          .team-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .team-card:hover .team-image img {
            transform: scale(1.05);
        }
    .team-card:hover {
      transform: translateY(-10px);
    }
    
    .team-image {
      height: 250px;
      background: #e2e8f0;
      display: flex;
      align-items: center;
      justify-content: center;
      color: var(--text-secondary);
      font-size: 4rem;
    }
    
    .team-info {
      padding: 25px 20px;
    }
    
    .team-info h3 {
      margin-bottom: 5px;
    }
    
    .team-role {
      color: var(--primary);
      font-weight: 500;
      margin-bottom: 15px;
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
      
      .page-header h1 {
        font-size: 2.5rem;
      }
      
      .about-content {
        grid-template-columns: 1fr;
        gap: 40px;
      }
      
      .mv-grid {
        grid-template-columns: 1fr;
      }
      
      .timeline-container::before {
        left: 30px;
      }
      
      .timeline-item {
        width: 100%;
        padding-left: 70px;
        padding-right: 0;
        text-align: left;
      }
      
      .timeline-item:nth-child(odd) {
        left: 0;
        padding-right: 0;
        text-align: left;
      }
      
      .timeline-item:nth-child(even) {
        left: 0;
        padding-left: 70px;
      }
      
      .timeline-dot {
        left: 20px !important;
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
    }
    
    @media (max-width: 576px) {
      .btn {
        width: 100%;
        max-width: 250px;
      }
      
      .mv-card, .value-card, .team-card {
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
            <li><a href="index">Home</a></li>
            <li><a href="about" class="active">About</a></li>
            <!-- <li><a href="services.html">Services</a></li>
            <li><a href="doctors.html">Doctors</a></li> -->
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

  <!-- Page Header -->
  <section class="page-header">
    <div class="container">
      <h1>About Pulse Point Hospital</h1>
      <ul class="breadcrumb">
        <li><a href="index">Home</a></li>
        <li><a href="about" class="active">About Us</a></li>
      </ul>
    </div>
  </section>

  <!-- About Intro -->
  <section class="about-intro">
    <div class="container">
      <div class="about-content">
        <div class="about-text">
          <h2>Our Story</h2>
          <p>Pulse Point Hospital is a leading healthcare facility committed to providing high-quality medical care with compassion and integrity. Established in 2010, we've grown from a small community clinic to a comprehensive medical center serving the entire region.</p>
          <p>Our journey began with a simple vision: to create a healthcare institution where patients receive not just treatment, but genuine care and attention. Over the years, we've expanded our services, invested in cutting-edge technology, and assembled a team of dedicated healthcare professionals who share our commitment to excellence.</p>
          <p>Today, Pulse Point Hospital stands as a testament to what can be achieved when medical expertise meets heartfelt compassion. We offer a full range of healthcare services — from routine diagnostics to specialized treatments — all under one roof.</p>
          <a href="contact" class="btn">Get in Touch</a>
        </div>
        <div class="about-image">
          <img src="{{asset('images/reception.jpg')}}" alt="Pulse Point Hospital Building">
        </div>
      </div>
    </div>
  </section>

  <!-- Mission & Vision -->
  <section class="mission-vision">
    <div class="container">
      <div class="mv-grid">
        <div class="mv-card">
          <div class="mv-icon">
            <i class="fas fa-bullseye"></i>
          </div>
          <h3>Our Mission</h3>
          <p>To enhance the health and well-being of our community through excellence in patient care, education, and innovation. We strive to provide accessible, comprehensive healthcare services that meet the highest standards of quality and safety.</p>
        </div>
        
        <div class="mv-card">
          <div class="mv-icon">
            <i class="fas fa-eye"></i>
          </div>
          <h3>Our Vision</h3>
          <p>To be the most trusted and advanced healthcare institution in the region, recognized for clinical excellence, patient-centered care, and community leadership. We envision a future where every individual has access to exceptional healthcare.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Values Section -->
  <section class="values">
    <div class="container">
      <div class="section-title">
        <h2>Our Values</h2>
        <p>The principles that guide everything we do at Pulse Point Hospital</p>
      </div>
      
      <div class="values-grid">
        <div class="value-card">
          <div class="value-icon">
            <i class="fas fa-heart"></i>
          </div>
          <h3>Compassion</h3>
          <p>We treat every patient with empathy, kindness, and respect, understanding that healing involves both body and spirit.</p>
        </div>
        
        <div class="value-card">
          <div class="value-icon">
            <i class="fas fa-award"></i>
          </div>
          <h3>Excellence</h3>
          <p>We are committed to the highest standards of medical care, continuously improving our practices and outcomes.</p>
        </div>
        
        <div class="value-card">
          <div class="value-icon">
            <i class="fas fa-users"></i>
          </div>
          <h3>Collaboration</h3>
          <p>We work together as a team, valuing the contributions of every staff member in delivering comprehensive care.</p>
        </div>
        
        <div class="value-card">
          <div class="value-icon">
            <i class="fas fa-shield-alt"></i>
          </div>
          <h3>Integrity</h3>
          <p>We practice ethical medicine, maintaining transparency and honesty in all our interactions and decisions.</p>
        </div>
        
        <div class="value-card">
          <div class="value-icon">
            <i class="fas fa-lightbulb"></i>
          </div>
          <h3>Innovation</h3>
          <p>We embrace new technologies and treatment methods to provide the most advanced care available.</p>
        </div>
        
        <div class="value-card">
          <div class="value-icon">
            <i class="fas fa-hand-holding-heart"></i>
          </div>
          <h3>Community</h3>
          <p>We are dedicated to serving our community's health needs and contributing to its overall wellbeing.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Timeline -->
  <section class="timeline">
    <div class="container">
      <div class="section-title">
        <h2>Our Journey</h2>
        <p>Milestones in our growth and development</p>
      </div>
      
      <div class="timeline-container">
        <div class="timeline-item">
          <div class="timeline-dot"></div>
          <div class="timeline-content">
            <div class="timeline-year">2010</div>
            <h3>Foundation</h3>
            <p>Pulse Point Hospital was established with 50 beds and basic medical services, focusing on primary care for the local community.</p>
          </div>
        </div>
        
        <div class="timeline-item">
          <div class="timeline-dot"></div>
          <div class="timeline-content">
            <div class="timeline-year">2013</div>
            <h3>Expansion</h3>
            <p>We expanded our facility to 120 beds and introduced specialized departments including cardiology and orthopedics.</p>
          </div>
        </div>
        
        <div class="timeline-item">
          <div class="timeline-dot"></div>
          <div class="timeline-content">
            <div class="timeline-year">2016</div>
            <h3>Technology Upgrade</h3>
            <p>Invested in state-of-the-art medical equipment including MRI and CT scanners, enhancing our diagnostic capabilities.</p>
          </div>
        </div>
        
        <div class="timeline-item">
          <div class="timeline-dot"></div>
          <div class="timeline-content">
            <div class="timeline-year">2019</div>
            <h3>Recognition</h3>
            <p>Awarded "Hospital of the Year" for excellence in patient care and community service by the Regional Health Authority.</p>
          </div>
        </div>
        
        <div class="timeline-item">
          <div class="timeline-dot"></div>
          <div class="timeline-content">
            <div class="timeline-year">2022</div>
            <h3>Modernization</h3>
            <p>Completed a major renovation project, introducing smart hospital technologies and expanding our emergency department.</p>
          </div>
        </div>
        
        <div class="timeline-item">
          <div class="timeline-dot"></div>
          <div class="timeline-content">
            <div class="timeline-year">2025</div>
            <h3>Future Vision</h3>
            <p>Planning to open two satellite clinics to extend our reach and provide more accessible healthcare across the region.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Leadership Team -->
  <section class="team">
    <div class="container">
      <div class="section-title">
        <h2>Leadership Team</h2>
        <p>Meet the dedicated professionals guiding our hospital</p>
      </div>
      
      <div class="team-grid">
        <div class="team-card">
          <div class="team-image">
            <img src="{{asset ('images/doctor2.jpg')}}" alt="">
            <!-- <i class="fas fa-user-md"></i> -->
          </div>
          <div class="team-info">
            <h3>Dr. Sarah Johnson</h3>
            <p class="team-role">Medical Director</p>
            <p>Board-certified physician with over 20 years of experience in healthcare administration and patient care.</p>
          </div>
        </div>
        
        <div class="team-card">
          <div class="team-image">
            <img src="{{asset ('images/doctor1.jpg')}}" alt="">
            
            <!-- <i class="fas fa-user-md"></i> -->
          </div>
          <div class="team-info">
            <h3>Michael Chen</h3>
            <p class="team-role">Chief of Surgery</p>
            <p>Renowned surgeon specializing in minimally invasive procedures with numerous publications in medical journals.</p>
          </div>
        </div>
        
        <div class="team-card">
          <div class="team-image">
            <img src="{{asset ('images/teacher3.jpg')}}" alt="">
            <!-- <i class="fas fa-user-md"></i> -->
          </div>
          <div class="team-info">
            <h3>Dr. Emily Rodriguez</h3>
            <p class="team-role">Head of Pediatrics</p>
            <p>Dedicated pediatrician with a special focus on childhood development and preventive care.</p>
          </div>
        </div>
        
        <div class="team-card">
          <div class="team-image">
            <img src="{{asset ('images/teacher4.jpg')}}" alt="">
            <!-- <i class="fas fa-user-md"></i> -->
          </div>
          <div class="team-info">
            <h3>James Wilson</h3>
            <p class="team-role">Administrative Director</p>
            <p>Healthcare management expert with extensive experience in hospital operations and patient services.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- CTA Section -->
  <section class="cta">
    <div class="container">
      <h2>Experience the Pulse Point Difference</h2>
      <p>Join thousands of patients who have trusted us with their healthcare needs. Schedule your appointment today.</p>
      <a href="contact.html" class="btn btn-accent">Book an Appointment</a>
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
            <li><a href="index.html">Home</a></li>
            <li><a href="about.html">About Us</a></li>
            <li><a href="services.html">Services</a></li>
            <li><a href="doctors.html">Doctors</a></li>
            <li><a href="contact.html">Contact</a></li>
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
       <p>&copy; {{ date('Y') }}  {{ now()->format('h:i A') }} Pulse Point Hospital. All Rights Reserved.</p>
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
    document.querySelectorAll('.mv-card, .value-card, .team-card, .timeline-item').forEach(el => {
      el.style.opacity = '0';
      el.style.transform = 'translateY(20px)';
      el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
      observer.observe(el);
    });
  </script>
</body>
</html>