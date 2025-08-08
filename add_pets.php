<?php
session_start();
$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $conn = new mysqli("localhost", "root", "", "pet_adoption_portal");

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $name        = $_POST['name'];
    $age         = $_POST['age'];
    $breed       = $_POST['breed'];
    $description = $_POST['description'];
    $category_id = $_POST['category_id'];
    $type        = $_POST['type'];
    $owner_id    = $_POST['owner_id'];
    $created_at  = date("Y-m-d H:i:s");

    // Handle file upload
    $image_url = "";
    if (isset($_FILES['image_file']) && $_FILES['image_file']['error'] === UPLOAD_ERR_OK) {
        $fileTmpPath = $_FILES['image_file']['tmp_name'];
        $fileName    = $_FILES['image_file']['name'];
        $fileExt     = pathinfo($fileName, PATHINFO_EXTENSION);
        $newFileName = uniqid('pet_', true) . '.' . $fileExt;
        $uploadDir   = 'uploads/';
        $destPath    = $uploadDir . $newFileName;

        if (move_uploaded_file($fileTmpPath, $destPath)) {
            $image_url = $destPath;
        } else {
            $error = "❌ Failed to upload image.";
        }
    }

    if (empty($name) || empty($age) || empty($breed) || empty($type) || empty($owner_id)) {
        $error = "❌ Please fill in all required fields.";
    } elseif (empty($error)) {
        $stmt = $conn->prepare("INSERT INTO pets (name, age, breed, description, category_id, image_url, owner_id, is_adopted, created_at, type)
                                VALUES (?, ?, ?, ?, ?, ?, ?, 0, ?, ?)");
        $stmt->bind_param("sississss", $name, $age, $breed, $description, $category_id, $image_url, $owner_id, $created_at, $type);

        if ($stmt->execute()) {
            $success = "✅ Pet added successfully!";
        } else {
            $error = "❌ Error: " . $stmt->error;
        }
        $stmt->close();
    }

    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Add Pet | PetConnect</title>
  <style>
    * { box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
    body {
      background: #eef7ff;
      margin: 0;
      padding: 40px 0;
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
    }
    .form-container {
      background: white;
      padding: 30px 25px;
      width: 100%;
      max-width: 500px;
      border-radius: 10px;
      box-shadow: 0 0 15px rgba(0,0,0,0.1);
    }
    h2 {
      text-align: center;
      color: #1a73e8;
      margin-bottom: 20px;
    }
    input, textarea, select {
      width: 100%;
      padding: 12px;
      margin: 10px 0;
      border-radius: 6px;
      border: 1px solid #ccc;
    }
    button {
      width: 100%;
      padding: 12px;
      background-color: #1a73e8;
      color: white;
      border: none;
      border-radius: 6px;
      font-size: 16px;
      cursor: pointer;
    }
    button:hover {
      background-color: #155ec4;
    }
    .message {
      padding: 10px;
      margin-bottom: 15px;
      border-radius: 6px;
      font-size: 14px;
      text-align: center;
    }
    .success { background: #d4edda; color: #155724; }
    .error   { background: #f8d7da; color: #721c24; }
  </style>
</head>
<body>
  <div class="form-container">
    <h2>Add New Pet</h2>

    <?php if (!empty($success)) echo "<div class='message success'>{$success}</div>"; ?>
    <?php if (!empty($error)) echo "<div class='message error'>{$error}</div>"; ?>

    <form method="POST" enctype="multipart/form-data">
      <input type="text" name="name" placeholder="Pet Name" required>
      <input type="number" name="age" placeholder="Age (in years)" required>
      <input type="text" name="breed" placeholder="Breed" required>
      <textarea name="description" placeholder="Short Description"></textarea>
      <input type="number" name="category_id" placeholder="Category ID (e.g., 1 = Cat)" required>
      <input type="file" name="image_file" accept="image/*" required>
      <select name="type" required>
        <option value="">Select Type</option>
        <option value="Cat">Cat</option>
        <option value="Dog">Dog</option>
        <option value="Fish">Fish</option>
        <option value="Bird">Bird</option>
      </select>
      <input type="number" name="owner_id" placeholder="Owner ID" required>
      <button type="submit">Add Pet</button>
    </form>
  </div>
</body>
</html>
