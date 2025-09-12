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

// Get clinic ID from URL
$clinic_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Get clinic details
$sql = "SELECT c.*, a.* 
        FROM clinics c 
        JOIN clinic_addresses a ON c.address_id = a.address_id
        WHERE c.clinic_id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $clinic_id);
$stmt->execute();
$result = $stmt->get_result();
$clinic = $result->fetch_assoc();

if (!$clinic) {
    header("Location: clinics.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title><?php echo htmlspecialchars($clinic['clinic_name']); ?> | PetConnect</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            margin: 0;
            padding: 20px;
            background-color: #f7f7f7;
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .clinic-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .clinic-name {
            font-size: 32px;
            color: #333;
            margin-bottom: 10px;
        }

        .section {
            margin-bottom: 25px;
            padding-bottom: 20px;
            border-bottom: 1px solid #eee;
        }

        .section-title {
            font-size: 20px;
            color: #444;
            margin-bottom: 10px;
        }

        .hours {
            white-space: pre-line;
        }

        .maps-btn {
            display: inline-block;
            background-color: #4CAF50;
            color: white;
            padding: 12px 25px;
            text-decoration: none;
            border-radius: 5px;
            transition: background-color 0.3s;
            margin-top: 20px;
        }

        .maps-btn:hover {
            background-color: #45a049;
        }

        .back-btn {
            display: inline-block;
            background-color: #666;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        .back-btn:hover {
            background-color: #555;
        }
    </style>
</head>
<body>
    <div class="container">
        <a href="clinics.php" class="back-btn">← Back to Clinics</a>
        
        <div class="clinic-header">
            <h1 class="clinic-name"><?php echo htmlspecialchars($clinic['clinic_name']); ?></h1>
        </div>

        <div class="section">
            <h2 class="section-title">About</h2>
            <p><?php echo htmlspecialchars($clinic['description']); ?></p>
        </div>

        <div class="section">
            <h2 class="section-title">Contact Information</h2>
            <p>
                <strong>Phone:</strong> <?php echo htmlspecialchars($clinic['phone']); ?><br>
                <?php if (!empty($clinic['email'])): ?>
                <strong>Email:</strong> <?php echo htmlspecialchars($clinic['email']); ?>
                <?php endif; ?>
            </p>
        </div>

        <div class="section">
            <h2 class="section-title">Address</h2>
            <p>
                <?php echo htmlspecialchars($clinic['street_address']); ?><br>
                <?php echo htmlspecialchars($clinic['city']); ?>, 
                <?php echo htmlspecialchars($clinic['state']); ?> 
                <?php echo htmlspecialchars($clinic['postal_code']); ?>
            </p>
            <a href="<?php echo htmlspecialchars($clinic['maps_link']); ?>" 
               target="_blank" class="maps-btn">View on Google Maps</a>
        </div>

        <div class="section">
            <h2 class="section-title">Opening Hours</h2>
            <div class="hours">
                <?php echo nl2br(htmlspecialchars($clinic['opening_hours'])); ?>
            </div>
        </div>
    </div>
</body>
</html><?php
$conn->close();
?>
