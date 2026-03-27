<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title></title>
</head>
<body>
<?php
$message = "";
$messageType = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = htmlspecialchars(trim($_POST["name"] ?? ""));
    $email = htmlspecialchars(trim($_POST["email"] ?? ""));
    $subject = htmlspecialchars(trim($_POST["subject"] ?? ""));
    $userMessage = htmlspecialchars(trim($_POST["message"] ?? ""));

    if (!empty($name) && !empty($email) && !empty($subject) && !empty($userMessage)) {
        $message = "Thank you, $name. Your message has been sent successfully.";
        $messageType = "success";
    } else {
        $message = "Please complete all fields before submitting.";
        $messageType = "error";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Student Portfolio</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: Arial, sans-serif;
      scroll-behavior: smooth;
    }

    body {
      background: #f4f7fb;
      color: #1e293b;
      line-height: 1.6;
    }

    a {
      text-decoration: none;
      color: inherit;
    }

    header {
      background: #0f172a;
      color: white;
      position: sticky;
      top: 0;
      z-index: 1000;
      box-shadow: 0 2px 12px rgba(0,0,0,0.08);
    }

    nav {
      width: 90%;
      max-width: 1150px;
      margin: auto;
      padding: 18px 0;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .logo {
      font-size: 24px;
      font-weight: bold;
      letter-spacing: 0.5px;
    }

    nav ul {
      list-style: none;
      display: flex;
      gap: 24px;
    }

    nav ul li a {
      color: #e2e8f0;
      font-weight: 600;
      transition: 0.3s;
    }

    nav ul li a:hover {
      color: #38bdf8;
    }

    .hero {
      background: linear-gradient(135deg, #0f172a, #1e3a8a);
      color: white;
      padding: 90px 20px;
    }

    .hero-container {
      width: 90%;
      max-width: 1150px;
      margin: auto;
      display: grid;
      grid-template-columns: 1.4fr 1fr;
      gap: 40px;
      align-items: center;
    }

    .hero-text h2 {
      font-size: 46px;
      margin-bottom: 15px;
    }

    .hero-text h2 span {
      color: #7dd3fc;
    }

    .hero-text p {
      font-size: 18px;
      color: #cbd5e1;
      margin-bottom: 28px;
      max-width: 600px;
    }

    .hero-buttons a {
      display: inline-block;
      padding: 13px 24px;
      border-radius: 8px;
      margin-right: 12px;
      font-weight: bold;
      transition: 0.3s;
    }

    .btn-primary {
      background: #38bdf8;
      color: #0f172a;
    }

    .btn-primary:hover {
      background: #0ea5e9;
    }

    .btn-outline {
      border: 2px solid #94a3b8;
      color: white;
    }

    .btn-outline:hover {
      border-color: #38bdf8;
      color: #38bdf8;
    }

    .hero-card {
      background: rgba(255,255,255,0.08);
      padding: 30px;
      border-radius: 16px;
      border: 1px solid rgba(255,255,255,0.15);
    }

    .hero-card h3 {
      font-size: 22px;
      margin-bottom: 15px;
      color: #ffffff;
    }

    .hero-card p {
      color: #dbeafe;
      margin-bottom: 10px;
    }

    section {
      width: 90%;
      max-width: 1150px;
      margin: 80px auto;
    }

    .section-title {
      text-align: center;
      font-size: 34px;
      margin-bottom: 10px;
      color: #0f172a;
    }

    .section-subtitle {
      text-align: center;
      color: #64748b;
      margin-bottom: 40px;
      font-size: 16px;
    }

    .card {
      background: white;
      border-radius: 14px;
      padding: 35px;
      box-shadow: 0 8px 24px rgba(15, 23, 42, 0.08);
    }

    .about-grid {
      display: grid;
      grid-template-columns: 2fr 1fr;
      gap: 30px;
      align-items: start;
    }

    .about-text p {
      margin-bottom: 16px;
      color: #475569;
      font-size: 16px;
    }

    .info-list {
      display: grid;
      gap: 16px;
    }

    .info-item {
      background: #f8fafc;
      border-left: 4px solid #38bdf8;
padding: 16px;
      border-radius: 8px;
    }

    .info-item h4 {
      margin-bottom: 6px;
      color: #0f172a;
    }

    .info-item p {
      color: #64748b;
      font-size: 15px;
    }

    .projects-grid,
    .skills-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
      gap: 24px;
    }

    .project-box,
    .skill-box {
      background: white;
      border-radius: 14px;
      padding: 25px;
      box-shadow: 0 8px 24px rgba(15, 23, 42, 0.08);
      transition: 0.3s;
      border-top: 4px solid transparent;
    }

    .project-box:hover,
    .skill-box:hover {
      transform: translateY(-6px);
      border-top-color: #38bdf8;
    }

    .project-box h3,
    .skill-box h3 {
      margin-bottom: 12px;
      color: #0f172a;
      font-size: 20px;
    }

    .project-box p,
    .skill-box p {
      color: #64748b;
      font-size: 15px;
    }

    .contact-container {
      max-width: 800px;
      margin: auto;
    }

    .message {
      padding: 14px 16px;
      border-radius: 8px;
      margin-bottom: 20px;
      font-weight: bold;
    }

    .success {
      background: #dcfce7;
      color: #166534;
      border: 1px solid #86efac;
    }

    .error {
      background: #fee2e2;
      color: #991b1b;
      border: 1px solid #fca5a5;
    }

    form {
      display: grid;
      gap: 16px;
    }

    form input,
    form textarea {
      width: 100%;
      padding: 14px;
      border: 1px solid #cbd5e1;
      border-radius: 8px;
      font-size: 15px;
      outline: none;
      transition: 0.3s;
      background: #fff;
    }

    form input:focus,
    form textarea:focus {
      border-color: #38bdf8;
      box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.15);
    }

    form textarea {
      min-height: 150px;
      resize: vertical;
    }

    form button {
      background: #0f172a;
      color: white;
      border: none;
      padding: 14px;
      border-radius: 8px;
      font-size: 16px;
      font-weight: bold;
      cursor: pointer;
      transition: 0.3s;
    }

    form button:hover {
      background: #1e3a8a;
    }

    footer {
      background: #0f172a;
      color: #cbd5e1;
      text-align: center;
      padding: 25px 20px;
      margin-top: 40px;
    }

    @media (max-width: 900px) {
      .hero-container,
      .about-grid {
        grid-template-columns: 1fr;
      }

      .hero-text h2 {
        font-size: 36px;
      }
    }

    @media (max-width: 768px) {
      nav {
        flex-direction: column;
        gap: 14px;
      }

      nav ul {
        flex-wrap: wrap;
        justify-content: center;
        gap: 14px;
      }

      .hero {
        padding: 70px 20px;
      }

      .hero-text h2 {
        font-size: 30px;
      }

      .hero-text p {
        font-size: 16px;
      }

      .section-title {
        font-size: 28px;
      }
    }
  </style>
</head>
<body>

<header>
  <nav>
    <div class="logo">Student Portfolio</div>
    <ul>
      <li><a href="#home">Home</a></li>
      <li><a href="#about">About</a></li>
      <li><a href="#projects">Projects</a></li>
      <li><a href="#skills">Skills</a></li>
      <li><a href="#contact">Contact</a></li>
    </ul>
  </nav>
</header>

<section class="hero" id="home">
  <div class="hero-container">
    <div class="hero-text">
      <h2>Hello, I'm <span>Thea Rith</span></h2>
      <p>
        
      </p>
      <div class="hero-buttons">
        <a href="#projects" class="btn-primary">View Projects</a>
        <a href="#contact" class="btn-outline">Contact Me</a>
      </div>
    </div>

    <div class="hero-card">
      <h3>Profile Summary</h3>
      <p><strong>Role:</strong> Student</p>
      <p><strong>Field of Interest:</strong> Informationn Technology</p>
      <p><strong>Focus:</strong> HTML, PHP, and UX/UI.</p>
<p><strong>Goal:</strong> Build practical and professional projects</p>
    </div>
  </div>
</section>

<section id="about">
  <h2 class="section-title">About Me</h2>
  <p class="section-subtitle">A brief introduction to my academic background and interests</p>

  <div class="card about-grid">
    <div class="about-text">
      <p>
        I am a motivated student with a strong interest in technology and website development.
        I enjoy learning how websites work and improving my ability to build clean and useful digital projects.
      </p>
      <p>
        My current learning journey includes HTML, PHP and other important concepts in web design and programming.
        I believe that consistent practice and real projects are the best ways to improve my skills.
      </p>
      <p>
        Through this portfolio, I want to present my work, academic interests, and personal growth as a student in a professional format.
      </p>
    </div>

    <div class="info-list">
      <div class="info-item">
        <h4>Education</h4>
        <p>Student focused on technology and digital learning</p>
      </div>
      <div class="info-item">
        <h4>Strengths</h4>
        <p>Responsibility, communication, and problem solving</p>
      </div>
      <div class="info-item">
        <h4>Future Goal</h4>
        <p>Develop professional websites and real-world projects</p>
      </div>
    </div>
  </div>
</section>

<section id="projects">
  <h2 class="section-title">Projects</h2>
  <p class="section-subtitle">Examples of academic and personal work</p>

  <div class="projects-grid">
    <div href="Homepage.php" class="project-box">
      <h3>Portfolio Website</h3>
      <p>A professional student portfolio website designed with HTML, PHP, and clean user interface principles.</p>
    </div>

    <div class="project-box">
      <h3>Contact Form System</h3>
      <p>A PHP-based contact form that validates user input and displays feedback messages after submission.</p>
    </div>

    <div class="project-box">
      <h3>School Project</h3>
      <p>An academic web or database project created to practice system design, structure, and organization.</p>
    </div>

    <div class="project-box">
      <h3>Learning Project</h3>
      <p>A simple practice project made to improve coding knowledge and strengthen web development skills.</p>
    </div>
  </div>
</section>

<section id="skills">
  <h2 class="section-title">Skills</h2>
  <p class="section-subtitle">Technical and personal skills I am developing</p>

  <div class="skills-grid">
    <div class="skill-box">
      <h3>HTML</h3>
      <p>Creating structured and meaningful webpage content.</p>
    </div>

    <div class="skill-box">
      <h3>CSS</h3>
      <p>Designing responsive and visually clean layouts.</p>
    </div>

    <div class="skill-box">
      <h3>PHP</h3>
      <p>Handling forms and writing simple server-side logic.</p>
    </div>

    <div class="skill-box">
      <h3>JavaScript</h3>
      <p>Learning interactive web features and dynamic behavior.</p>
    </div>

    <div class="skill-box">
      <h3>Problem Solving</h3>
      <p>Thinking logically to fix issues and improve solutions.</p>
    </div>

    <div class="skill-box">
      <h3>Communication</h3>
      <p>Expressing ideas clearly in study and project work.</p>
    </div>
  </div>
</section>

<section id="contact">
  <h2 class="section-title">Contact</h2>
  <p class="section-subtitle">Feel free to send me a message</p>

  <div class="card contact-container">
    <?php if ($message != ""): ?>
      <div class="message <?php echo $messageType; ?>">
        <?php echo $message; ?>
      </div>
    <?php endif; ?>

    <form method="POST" action="">
      <input type="text" name="name" placeholder="Your Name">
      <input type="email" name="email" placeholder="Your Email">
      <input type="text" name="subject" placeholder="Subject">
      <textarea name="message" placeholder="Write your message here..."></textarea>
      <button type="submit">Send Message</button>
    </form>
  </div>
</section>
<!-- Contact Section -->
<section class="py-5 bg-white">
    <div class="container">
        <!-- Title -->
        <h2 class="text-center section-title mb-3 fw-bold fs-1">ទាក់ទងមកយើងខ្ញុំ</h2>
        
        <!-- Subtitle (from screenshot) -->
        <p class="text-center fw-semibold mb-5" style="color:#2c3e50;">
            សួរសំណួរ • ស្នើសុំព័ត៌មាន • បញ្ជាក់ស្តុក • យើងរីករាយជួយអ្នកជានិច្ច
        </p>
        
        <div class="row justify-content-center g-4">
            
            <!-- Facebook -->
            <div class="col-md-4 col-sm-6">
                <a href="https://www.facebook.com/share/1EJyuHEjFu/?mibextid=wwXIfr" target="_blank" class="text-decoration-none">
                    <div class="card contact-card text-center border-0 shadow-sm h-100">
                        <div class="card-body py-5">
                            <i class="bi bi-facebook display-1 text-primary mb-4 d-block"></i>
                            <h4 class="fw-bold">FACEBOOK</h4>
                            <p class="text-muted mt-2">ឆ្លើយតបរហ័ស 24/7</p>
                        </div>
                    </div>
                </a>
            </div>

            <!-- Telegram -->
            <div class="col-md-4 col-sm-6">
                <a href="https://t.me/i_am_Theaa_Rithhh" target="_blank" class="text-decoration-none">
                    <div class="card contact-card text-center border-0 shadow-sm h-100">
                        <div class="card-body py-5">
                            <i class="bi bi-telegram display-1 text-info mb-4 d-block"></i>
                            <h4 class="fw-bold">TELEGRAM</h4>
                            <p class="text-muted mt-2">ផ្ញើសារផ្ទាល់ </p>
                        </div>
                    </div>
                </a>
            </div>

            <!-- Email -->
            <div class="col-md-4 col-sm-6">
                <a href="mailto:Riththeaaa@gmail.com" class="text-decoration-none">
                    <div class="card contact-card text-center border-0 shadow-sm h-100">
                        <div class="card-body py-5">
                            <i class="bi bi-envelope-at display-1 text-danger mb-4 d-block"></i>
                            <h4 class="fw-bold">EMAIL</h4>
                            <p class="text-muted mt-2">Riththeaaa@gmail.com</p>
                        </div>
                    </div>
                </a>
            </div>

        </div>
    </div>
</section>
<footer>
<p>&copy; 2026 Student Portfolio. All rights reserved.</p>
</footer>

</body>
</html>
</body>
</html>