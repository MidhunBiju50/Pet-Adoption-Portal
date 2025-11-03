<?php
require_once 'check_admin.php';
checkAdmin();
require_once '../db_connect.php';

$success = $error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data
    $clinic_name = trim($_POST['clinic_name']);
    $street = trim($_POST['street_address']);
    $city = trim($_POST['city']);
    $state = trim($_POST['state']);
    $postal_code = trim($_POST['postal_code']);
    $phone = trim($_POST['phone']);
    $email = trim($_POST['email']);
    $description = trim($_POST['description']);
    $opening_hours = trim($_POST['opening_hours']);
    $maps_link = trim($_POST['maps_link']);

    if (empty($clinic_name) || empty($street) || empty($city) || empty($phone)) {
        $error = "Required fields cannot be empty";
    } else {
        $conn->begin_transaction();
        try {
            // Insert address first
            $stmt = $conn->prepare("INSERT INTO clinic_addresses (street_address, city, state, postal_code, maps_link) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("sssss", $street, $city, $state, $postal_code, $maps_link);
            $stmt->execute();
            $address_id = $conn->insert_id;

            // Insert clinic details
            $stmt = $conn->prepare("INSERT INTO clinics (clinic_name, address_id, description, phone, email, opening_hours) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("sissss", $clinic_name, $address_id, $description, $phone, $email, $opening_hours);
            $stmt->execute();

            $conn->commit();
            $success = "Clinic added successfully!";
            header("Location: manage_clinics.php");
            exit();
        } catch (Exception $e) {
            $conn->rollback();
            $error = "Error adding clinic: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Clinic | Admin Dashboard</title>
    <style>
        .container { max-width: 800px; margin: 2rem auto; padding: 0 1rem; }
        .form-group { margin-bottom: 1rem; }
        label { display: block; margin-bottom: 0.5rem; }
        input, textarea { width: 100%; padding: 0.5rem; margin-bottom: 1rem; }
        .btn { padding: 0.5rem 1rem; border-radius: 5px; cursor: pointer; }
        .error { color: red; }
        .success { color: green; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Add New Clinic</h1>
        <?php if ($error): ?>
            <div class="error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        <?php if ($success): ?>
            <div class="success"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label>Clinic Name *</label>
                <input type="text" name="clinic_name" required>
            </div>

            <div class="form-group">
                <label>Street Address *</label>
                <input type="text" name="street_address" required>
            </div>

            <div class="form-group">
                <label>City *</label>
                <input type="text" name="city" required>
            </div>

            <div class="form-group">
                <label>State</label>
                <input type="text" name="state">
            </div>

            <div class="form-group">
                <label>Postal Code</label>
                <input type="text" name="postal_code">
            </div>

            <div class="form-group">
                <label>Phone *</label>
                <input type="tel" name="phone" required>
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email">
            </div>

            <div class="form-group">
                <label>Description</label>
                <textarea name="description" rows="4"></textarea>
            </div>

            <div class="form-group">
                <label>Opening Hours</label>
                <textarea name="opening_hours" rows="4"></textarea>
            </div>

            <div class="form-group">
                <label>Google Maps Link</label>
                <input type="url" name="maps_link">
            </div>

            <button type="submit" class="btn btn-primary">Add Clinic</button>
            <a href="manage_clinics.php" class="btn">Cancel</a>
        </form>
    </div>
</body>
</html>