<?php
session_start();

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

// Get unique cities for the filter dropdown
$cityQuery = "SELECT DISTINCT city FROM clinic_addresses ORDER BY city";
$cityResult = $conn->query($cityQuery);

// Get selected city from filter
$selectedCity = isset($_GET['city']) ? $_GET['city'] : '';

// Base query for clinics
$sql = "SELECT c.*, a.* 
        FROM clinics c 
        JOIN clinic_addresses a ON c.address_id = a.address_id";

// Add city filter if selected
if (!empty($selectedCity)) {
    $sql .= " WHERE a.city = '" . $conn->real_escape_string($selectedCity) . "'";
}

$sql .= " ORDER BY c.clinic_name";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Pet Clinics | PetConnect</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            margin: 0;
            padding: 20px;
            background-color: #f7f7f7;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
        }

        .filter-section {
            text-align: center;
            margin-bottom: 30px;
        }

        select {
            padding: 8px 15px;
            border-radius: 5px;
            border: 1px solid #ddd;
            font-size: 16px;
        }

        .clinics-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 30px;
            padding: 20px;
        }

        .clinic-card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .clinic-name {
            font-size: 24px;
            color: #333;
            margin-bottom: 15px;
        }

        .clinic-info {
            margin-bottom: 15px;
        }

        .clinic-description {
            color: #666;
            margin-bottom: 15px;
            line-height: 1.5;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .more-link {
            display: inline-block;
            color: #4CAF50;
            text-decoration: none;
            font-weight: 500;
            margin-top: 10px;
            transition: color 0.3s;
        }

        .more-link:hover {
            color: #45a049;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Pet Clinics</h1>
        <p>Find veterinary clinics near you</p>
    </div>

    <div class="filter-section">
        <form method="GET" action="">
            <select name="city" onchange="this.form.submit()">
                <option value="">All Locations</option>
                <?php
                while ($cityRow = $cityResult->fetch_assoc()) {
                    $selected = ($selectedCity === $cityRow['city']) ? 'selected' : '';
                    echo "<option value='" . htmlspecialchars($cityRow['city']) . "' $selected>" . 
                         htmlspecialchars($cityRow['city']) . "</option>";
                }
                ?>
            </select>
        </form>
    </div>

    <div class="clinics-container">
        <?php
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo "<div class='clinic-card'>";
                echo "<h2 class='clinic-name'>" . htmlspecialchars($row['clinic_name']) . "</h2>";
                
                echo "<div class='clinic-description'>" . htmlspecialchars($row['description']) . "</div>";
                echo "<a href='clinic-details.php?id=" . $row['clinic_id'] . "' class='more-link'>More →</a>";
                echo "</div>";
            }
        } else {
            echo "<p>No clinics found in this location.</p>";
        }
        $conn->close();
        ?>
    </div>
</body>
</html>
