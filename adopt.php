<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "pet_adoption_portal");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$pet_id = isset($_GET['pet_id']) ? intval($_GET['pet_id']) : 0;
$user_id = $_SESSION['user_id'];
$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $message = trim($_POST['message']);

    $stmt = $conn->prepare("INSERT INTO adoption_requests (user_id, pet_id, notes) VALUES (?, ?, ?)");
    $stmt->bind_param("iis", $user_id, $pet_id, $message);

    if ($stmt->execute()) {
        // Update pet status to Pending
        $update_stmt = $conn->prepare("UPDATE pets SET status = 'Pending' WHERE pet_id = ?");
        $update_stmt->bind_param("i", $pet_id);
        $update_stmt->execute();
        $update_stmt->close();
        
        $success = "✅ Adoption request sent successfully!";
    } else {
        $error = "❌ Failed to submit request.";
    }
    $stmt->close();
}

// Fetch pet details with image
$pet = null;
if ($pet_id > 0) {
    $stmt = $conn->prepare("
        SELECT p.name, pi.image_path 
        FROM pets p
        LEFT JOIN (
            SELECT pet_id, image_path 
            FROM pet_images 
            WHERE is_primary = TRUE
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
  <meta charset="UTF-8" />
  <title>Adopt Pet</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: #f2f6ff;
      padding: 40px;
      text-align: center;
    }
    .pet-card {
      background: white;
      padding: 30px;
      margin: auto;
      width: 400px;
      border-radius: 10px;
      box-shadow: 0 0 15px rgba(0,0,0,0.1);
    }
    .pet-card img {
      width: 100%;
      max-height: 250px;
      object-fit: cover;
      border-radius: 8px;
    }
    textarea {
      width: 100%;
      height: 100px;
      margin-top: 20px;
      padding: 10px;
      border-radius: 6px;
      border: 1px solid #ccc;
    }
    button {
      margin-top: 15px;
      background: #1a73e8;
      color: white;
      padding: 10px 20px;
      border: none;
      border-radius: 6px;
      cursor: pointer;
    }
    .success { color: green; margin-top: 15px; }
    .error { color: red; margin-top: 15px; }
  </style>
</head>
<body>

  <div class="pet-card">
    <?php if ($pet): ?>
      <h2>Adopt <?= htmlspecialchars($pet['name']) ?></h2>
      <img src="<?= htmlspecialchars($pet['image_path']) ?>" alt="<?= htmlspecialchars($pet['name']) ?>" />
      
      <form method="POST">
        <label for="message">Why do you want to adopt?</label><br/>
        <textarea name="message" placeholder="Write your reason here..." required></textarea><br/>
        <button type="submit">Submit Request</button>
      </form>

      <?php if ($success) echo "<div class='success'>$success</div>"; ?>
      <?php if ($error) echo "<div class='error'>$error</div>"; ?>
    
    <?php else: ?>
      <p>Pet not found!</p>
    <?php endif; ?>
  </div>

</body>
</html>
