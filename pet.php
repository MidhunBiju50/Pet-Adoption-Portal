<?php
session_start();
$conn = new mysqli("localhost", "root", "", "pet_adoption_portal");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$pet = null;
$specific_details = null;

if (isset($_GET['pet_id'])) {
    $pet_id = intval($_GET['pet_id']);
    
    // Get pet info with address and primary image
    $stmt = $conn->prepare("
        SELECT p.*, a.street, a.city, a.state, a.postal_code, a.country,
               pi.image_path
        FROM pets p 
        LEFT JOIN address a ON p.address_id = a.address_id 
        LEFT JOIN (
            SELECT pet_id, image_path 
            FROM pet_images 
            WHERE is_primary = TRUE 
            LIMIT 1
        ) pi ON p.pet_id = pi.pet_id
        WHERE p.pet_id = ?
    ");
    $stmt->bind_param("i", $pet_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $pet = $result->fetch_assoc();
    $stmt->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Pet Details | PetConnect</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: #f9f9f9;
      margin: 0;
      padding: 20px;
    }
    .container {
      max-width: 800px;
      background: white;
      margin: 40px auto;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 0 15px rgba(0,0,0,0.1);
    }
    img {
      max-width: 100%;
      border-radius: 10px;
    }
    h2 {
      color: #1a73e8;
      margin-bottom: 10px;
    }
    .info p {
      margin: 8px 0;
      font-size: 16px;
    }
    .adopt-btn {
      display: inline-block;
      margin-top: 20px;
      padding: 12px 24px;
      font-size: 16px;
      background-color: #1a73e8;
      color: white;
      text-decoration: none;
      border-radius: 6px;
    }
    .adopt-btn:hover {
      background-color: #155ec4;
    }
  </style>
</head>
<body>
  <div class="container">
    <?php if ($pet): ?>
      <h2><?= htmlspecialchars($pet['name']) ?> (<?= htmlspecialchars($pet['type']) ?>)</h2>
      <img src="<?= htmlspecialchars($pet['image_url']) ?>" alt="Pet Image" />
      <div class="info">
        <p><strong>Age:</strong> <?= htmlspecialchars($pet['age']) ?></p>
        <p><strong>Breed:</strong> <?= htmlspecialchars($pet['breed']) ?></p>
        <p><strong>Description:</strong> <?= htmlspecialchars($pet['description']) ?></p>
        <p><strong>Category ID:</strong> <?= htmlspecialchars($pet['category_id']) ?></p>
        <p><strong>Owner ID:</strong> <?= htmlspecialchars($pet['owner_id']) ?></p>
        <p><strong>Status:</strong> <?= $pet['is_adopted'] ? "Already Adopted" : "Available for Adoption" ?></p>
        <p><strong>Posted on:</strong> <?= htmlspecialchars($pet['created_at']) ?></p>
      </div>

      <?php if (!$pet['is_adopted']): ?>
        <a class="adopt-btn" href="adopt_pet.php?pet_id=<?= $pet['pet_id'] ?>">Adopt This Pet</a>
      <?php else: ?>
        <p style="color: green; font-weight: bold;">This pet has already been adopted.</p>
      <?php endif; ?>
      
    <?php else: ?>
      <p>Pet not found.</p>
    <?php endif; ?>
  </div>
</body>
</html>
