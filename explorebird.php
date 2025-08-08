<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "pet_adoption_portal";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "
    SELECT p.*, pi.image_path 
    FROM pets p
    LEFT JOIN (
        SELECT pet_id, image_path 
        FROM pet_images 
        WHERE is_primary = TRUE
    ) pi ON p.pet_id = pi.pet_id
    WHERE p.type = 'bird' AND p.status = 'Available'
    ORDER BY p.created_at DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Explore Birds | PetConnect</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            margin: 0;
            padding: 20px;
            background-color: #f7fdfc;
            text-align: center;
        }

        h2 {
            font-size: 28px;
            margin-bottom: 30px;
        }

        .container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 30px;
        }

        .card {
            background: #fff;
            width: 250px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            overflow: hidden;
            transition: transform 0.2s ease;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .card img {
            width: 100%;
            height: 180px;
            object-fit: cover;
        }

        .card h3 {
            margin: 10px 0 5px;
            font-size: 20px;
            color: #333;
        }

        .card p {
            margin: 4px 12px;
            font-size: 14px;
            color: #555;
        }

        .adopt-btn {
            display: inline-block;
            margin: 12px 0 16px;
            padding: 8px 18px;
            background-color: #4ec08d;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            transition: background 0.2s;
        }

        .adopt-btn:hover {
            background-color: #379a70;
        }
    </style>
</head>
<body>
    <h2>Available Birds for Adoption 🐦</h2>
    <div class="container">
        <?php
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo "<div class='card'>";
                echo "<img src='" . htmlspecialchars($row["image_path"]) . "' alt='" . htmlspecialchars($row["name"]) . "'>";
                echo "<h3>" . htmlspecialchars($row["name"]) . "</h3>";
                echo "<p>" . htmlspecialchars($row["breed"]) . " - Age: " . htmlspecialchars($row["age"]) . "</p>";
                echo "<p>" . htmlspecialchars($row["description"]) . "</p>";
                echo "<a class='adopt-btn' href='pet.php?id=" . $row["pet_id"] . "'>Adopt</a>";
                echo "</div>";
            }
        } else {
            echo "<p>No birds available for adoption right now.</p>";
        }
        $conn->close();
        ?>
    </div>
</body>
</html>
