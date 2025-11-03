<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>View Pets | PetConnect</title>
  <audio id="catAudio" src="audio/cat.mp3" preload="auto"></audio>
  <audio id="dogAudio" src="audio/dog.mp3" preload="auto"></audio>
  <audio id="birdAudio" src="audio/birds.mp3" preload="auto"></audio>
  <audio id="fishAudio" src="audio/fish.mp3" preload="auto"></audio>
  <style>
    * {
      box-sizing: border-box;
      font-family: 'Segoe UI', sans-serif;
      margin: 0;
      padding: 0;
    }

    body {
      background-color: #f7f9fb;
      padding: 20px;
    }

    header {
      background-color: #ffffff;
      padding: 15px 30px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
      margin-bottom: 30px;
      flex-wrap: wrap;
    }

    .logo {
      font-size: 22px;
      font-weight: bold;
      color: #1a73e8;
    }

    nav a, nav span {
      text-decoration: none;
      color: #444;
      font-weight: 500;
      padding: 8px 14px;
    }

    h2 {
      text-align: center;
      margin-bottom: 30px;
      font-size: 28px;
    }

    .cards-container {
      display: flex;
      justify-content: center;
      gap: 30px;
      flex-wrap: wrap;
    }

    .card {
      background-color: white;
      width: 220px;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      text-align: center;
      text-decoration: none;
      color: inherit;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .card:hover {
      transform: translateY(-8px);
      box-shadow: 0 10px 20px rgba(0,0,0,0.15);
    }

    .card img {
      width: 100%;
      height: 160px;
      object-fit: contain;
      padding: 15px;
      background-color: #fff;
    }

    .card h3 {
      padding: 10px 0 20px;
      font-size: 20px;
      color: #1a73e8;
    }

    .footer {
      text-align: center;
      margin-top: 40px;
      color: #888;
    }

    @media (max-width: 600px) {
      .card {
        width: 100%;
        max-width: 320px;
      }
    }
  </style>
</head>
<body>

<header>
  <div class="logo">🐾 PetConnect</div>
  <nav>
    <a href="index.php">Home</a>
    <?php if (isset($_SESSION['user_id'])): ?>
      <span>👋 Welcome, <?php echo htmlspecialchars($_SESSION['fname']); ?></span>
      <a href="adoption_requests.php">your requests</a>
      
      <a href="logout.php">Logout</a>
    <?php else: ?>
      <a href="login.php">Login</a>
      <a href="register.php">Register</a>
    <?php endif; ?>
  </nav>
</header>

<h2>Choose a Pet Category</h2>

<div class="cards-container">
  <div class="card" onclick="playAndNavigate('catAudio', 'explorecat.php')">
    <img src="images/fs6h_dhmp_230425.jpg" alt="Cats"> 
    <h3>Cats</h3>
  </div>

  <div class="card" onclick="playAndNavigate('dogAudio', 'exploredog.php')">
    <img src="images/dog-image.jpg" alt="Dogs">
    <h3>Dogs</h3>
  </div>

  <div class="card" onclick="playAndNavigate('birdAudio', 'explorebird.php')">
    <img src="images/bird.png" alt="Birds">
    <h3>Birds</h3>
  </div>

  <div class="card" onclick="playAndNavigate('fishAudio', 'explorefish.php')">
    <img src="images/fish-image.png" alt="Fish"> 
    <h3>Fish</h3>
  </div>
</div>

<script>
function playAndNavigate(audioId, page) {
  const audio = document.getElementById(audioId);
  
  // Reset and play the audio
  audio.currentTime = 0;
  audio.play();

  // Wait for the audio to finish or for 2 seconds, whichever comes first
  setTimeout(() => {
    window.location.href = page;
  }, Math.min(audio.duration * 1000, 2000));
}
</script>

<div class="footer">
  &copy; 2025 PetConnect | Built with ❤️ by Students
</div>

</body>
</html>
