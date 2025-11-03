<?php
session_start();
// Temporary debug info
echo "<!-- Debug: ";
var_dump($_SESSION);
echo " -->";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Pet Adoption Portal</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Segoe UI', sans-serif;
    }

    body {
      background-color: #f9f9f9;
      color: #333;
    }

    header {
      background-color: #ffffff;
      padding: 15px 30px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
    }

    .logo {
      font-size: 22px;
      font-weight: bold;
      color: #1a73e8;
    }

    nav {
      display: flex;
      align-items: center;
      gap: 15px;
    }

    nav a {
      text-decoration: none;
      color: #444;
      font-weight: 500;
      padding: 8px 14px;
    }

    .cta-btn {
      background-color: #1a73e8;
      color: white;
      padding: 8px 16px;
      border-radius: 5px;
      text-decoration: none;
      font-weight: 500;
    }

    .cta-btn.register {
      background-color: #34a853; /* green */
    }

    .hero {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 60px 10%;
      background: linear-gradient(90deg, #e0f2ff, #f7fbff);
      flex-wrap: wrap;
    }

    .hero-text {
      max-width: 50%;
    }

    .hero-text h1 {
      font-size: 48px;
      color: #333;
    }

    .hero-text p {
      font-size: 18px;
      margin: 20px 0;
      color: #555;
    }

    .hero-text ul {
      list-style: none;
      padding: 0;
      margin-bottom: 20px;
    }

    .hero-text ul li {
      margin: 8px 0;
      font-size: 16px;
    }

    .hero img {
      max-width: 40%;
    }

    .explore-btn {
      background-color: #1a73e8;
      color: white;
      padding: 12px 25px;
      font-size: 16px;
      border: none;
      border-radius: 6px;
      text-decoration: none;
    }

    .section {
      padding: 40px 10%;
      text-align: center;
    }

    .section h2 {
      font-size: 28px;
      margin-bottom: 20px;
    }

    .footer {
      background-color: #1a73e8;
      color: white;
      padding: 20px;
      text-align: center;
      margin-top: 40px;
    }

    @media screen and (max-width: 768px) {
      .hero {
        flex-direction: column;
        text-align: center;
      }

      .hero-text, .hero img {
        max-width: 100%;
      }

      .hero-text h1 {
        font-size: 36px;
      }
    }
  </style>
</head>
<body>

  <header>
    <div class="logo">🐾 PetConnect</div>
    <nav>
      <a href="#">Home</a>
      <a href="view-pets.php">Pets</a>
      <a href="clinics.php">Clinics</a>
      <a href="food.php">Pet Food</a>

      <?php if (isset($_SESSION['user_id'])): ?>
        <span>👋 Welcome, <?php echo htmlspecialchars($_SESSION['fname']); ?></span>
        <?php if (isset($_SESSION['is_admin']) && $_SESSION['is_admin']): ?>
          <a href="admin/dashboard.php" class="cta-btn" style="background-color: #db4437;">Admin Panel</a>
        <?php endif; ?>
        <a href="logout.php" class="cta-btn register">Logout</a>
      <?php else: ?>
        <a href="login.php" class="cta-btn">Login</a>
        <a href="register.php" class="cta-btn register">Register</a>
      <?php endif; ?>
    </nav>
  </header>

  <section class="hero">
    <div class="hero-text">
      <h1>Find Your New Best Friend</h1>
      <p>Join our mission to give every pet a loving home. Search, adopt, and make a difference today.</p>
      <ul>
        <li>✔ Adopt verified pets</li>
        <li>✔ Connect with real pet owners</li>
        <li>✔ Find nearby clinics & pet food</li>
        <li>✔ Admin-verified listings</li>
      </ul>
      <a href="view-pets.php" class="explore-btn">View Pets</a>
    </div>
    <img src="images/hero-image.png" alt="Pet Illustration" />
  </section>

  <section class="section">
    <h2>Our Services</h2>
    <p>Browse adoptable pets, connect with clinics, and ensure your pet’s well-being through verified resources.</p>
  </section>

  <footer class="footer">
    &copy; 2025 PetConnect | Built with ❤️ by Students
  </footer>

</body>
</html>
