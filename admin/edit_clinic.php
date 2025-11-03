<?php
require_once 'check_admin.php';
checkAdmin();
require_once '../db_connect.php';

$success = $error = "";
$clinic = null;

if (isset($_GET['id'])) {
    $clinic_id = (int)$_GET['id'];
    
    // Fetch clinic details
    $stmt = $conn->prepare("
        SELECT c.*, a.*
        FROM clinics c
        LEFT JOIN clinic_addresses a ON c.address_id = a.address_id
        WHERE c.clinic_id = ?
    ");
    $stmt->bind_param("i", $clinic_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $clinic = $result->fetch_assoc();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $clinic_id = (int)$_POST['clinic_id'];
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
    $address_id = (int)$_POST['address_id'];

    if (empty($clinic_name) || empty($street) || empty($city) || empty($phone)) {
        $error = "Required fields cannot be empty";
    } else {
        $conn->begin_transaction();
        try {
            // Update address
            $stmt = $conn->prepare("UPDATE clinic_addresses SET street_address=?, city=?, state=?, postal_code=?, maps_link=? WHERE address_id=?");
            $stmt->bind_param("sssssi", $street, $city, $state, $postal_code, $maps_link, $address_id);
            $stmt->execute();

            // Update clinic
            $stmt = $conn->prepare("UPDATE clinics SET clinic_name=?, description=?, phone=?, email=?, opening_hours=? WHERE clinic_id=?");
            $stmt->bind_param("sssssi", $clinic_name, $description, $phone, $email, $opening_hours, $clinic_id);
            $stmt->execute();

            $conn->commit();
            $success = "Clinic updated successfully!";
            header("Location: manage_clinics.php");
            exit();
        } catch (Exception $e) {
            $conn->rollback();
            $error = "Error updating clinic: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Clinic | Admin Dashboard</title>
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
        <h1>Edit Clinic</h1>
        <?php if ($error): ?>
            <div class="error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        <?php if ($success): ?>
            <div class="success"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>

        <?php if ($clinic): ?>
        <form method="POST" action="">
            <input type="hidden" name="clinic_id" value="<?php echo $clinic['clinic_id']; ?>">
            <input type="hidden" name="address_id" value="<?php echo $clinic['address_id']; ?>">

            <div class="form-group">
                <label>Clinic Name *</label>
                <input type="text" name="clinic_name" value="<?php echo htmlspecialchars($clinic['clinic_name']); ?>" required>
            </div>

            <div class="form-group">
                <label>Street Address *</label>
                <input type="text" name="street_address" value="<?php echo htmlspecialchars($clinic['street_address']); ?>" required>
            </div>

            <div class="form-group">
                <label>City *</label>
                <input type="text" name="city" value="<?php echo htmlspecialchars($clinic['city']); ?>" required>
            </div>

            <div class="form-group">
                <label>State</label>
                <input type="text" name="state" value="<?php echo htmlspecialchars($clinic['state']); ?>">
            </div>

            <div class="form-group">
                <label>Postal Code</label>
                <input type="text" name="postal_code" value="<?php echo htmlspecialchars($clinic['postal_code']); ?>">
            </div>

            <div class="form-group">
                <label>Phone *</label>
                <input type="tel" name="phone" value="<?php echo htmlspecialchars($clinic['phone']); ?>" required>
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" value="<?php echo htmlspecialchars($clinic['email']); ?>">
            </div>

            <div class="form-group">
                <label>Description</label>
                <textarea name="description" rows="4"><?php echo htmlspecialchars($clinic['description']); ?></textarea>
            </div>

            <div class="form-group">
                <label>Opening Hours</label>
                <textarea name="opening_hours" rows="4"><?php echo htmlspecialchars($clinic['opening_hours']); ?></textarea>
            </div>

            <div class="form-group">
                <label>Google Maps Link</label>
                <input type="url" name="maps_link" value="<?php echo htmlspecialchars($clinic['maps_link']); ?>">
            </div>

            <button type="submit" class="btn btn-primary">Update Clinic</button>
            <a href="manage_clinics.php" class="btn">Cancel</a>
        </form>
        <?php else: ?>
            <p>Clinic not found.</p>
            <a href="manage_clinics.php" class="btn">Back to Clinics</a>
        <?php endif; ?>
    </div>
</body>
</html>     