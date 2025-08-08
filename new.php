<?php
session_start();

// Database connection
$conn = new mysqli("localhost", "root", "", "pet_adoption_portal");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch cats from pets table
$sql = "SELECT * FROM pets WHERE type = 'Cat'";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
  <title>Explore Cats | PetConnect</title>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <style>
    * {
      box-sizing: border-box;
      font-family: 'Segoe UI', sans-serif;
    }

    body {
      background: #f5f5f5;
      padding: 40px 20px;
      margin: 0;
    }

    h1 {
      text-align: center;
      color: #333;
      margin-bottom: 40px;
    }

    .cards {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 25px;
    }

    .card {
      background: #fff;
      border-radius: 10px;
      width: 280px;
      padding: 20px;
      box-shadow: 0 0 15px rgba(0,0,0,0.1);
      text-align: center;
      transition: transform 0.3s ease;
    }

    .card:hover {
      transform: translateY(-5px);
    }

    .card img {
      width: 100%;
      height: 200px;
      object-fit: cover;
      border-radius: 8px;
      margin-bottom: 15px;
    }

    .card h3 {
      margin: 10px 0 5px;
      color: #1a73e8;
    }

    .card p {
      color: #666;
      font-size: 14px;
      margin: 4px 0;
    }

    .card a {
      display: inline-block;
      margin-top: 12px;
      background-color: #1a73e8;
      color: white;
      text-decoration: none;
      padding: 10px 18px;
      border-radius: 6px;
      font-size: 15px;
      transition: background-color 0.3s ease;
    }

    .card a:hover {
      background-color: #155fc1;
    }
  </style>
</head>
<body>

  <h1>Meet Our Lovely Cats 🐱</h1>

  <div class="cards">
    <?php if ($result && $result->num_rows > 0): ?>
      <?php while($row = $result->fetch_assoc()): ?>
        <div class="card">
          <img src="<?= htmlspecialchars($row['image']) ?>" alt="<?= htmlspecialchars($row['name']) ?>">
          <h3><?= htmlspecialchars($row['name']) ?></h3>
          <p><strong>Breed:</strong> <?= htmlspecialchars($row['breed']) ?></p>
          <p><strong>Age:</strong> <?= intval($row['age']) ?> years</p>
          <a href="adopt.php?pet_id=<?= $row['pet_id'] ?>">Adopt Now</a>
        </div>
      <?php endwhile; ?>
    <?php else: ?>
      <p style="text-align:center; color: #888;">No cats available for adoption right now.</p>
    <?php endif; ?>
  </div>

</body>
</html>

<?php $conn->close(); ?>
