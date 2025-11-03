<?php

require_once 'check_admin.php';
checkAdmin();
require_once '../db_connect.php';

// Handle Delete Action
if (isset($_POST['delete']) && isset($_POST['clinic_id'])) {
    $clinic_id = (int)$_POST['clinic_id'];
    $conn->query("DELETE FROM clinics WHERE clinic_id = $clinic_id");
    header("Location: manage_clinics.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Clinics | Admin Dashboard</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            background-color: #f5f5f5;
            padding: 2rem;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }

        .btn {
            padding: 0.5rem 1rem;
            border-radius: 5px;
            text-decoration: none;
            font-weight: 500;
            cursor: pointer;
            border: none;
        }

        .btn-primary {
            background-color: #1a73e8;
            color: white;
        }

        .btn-danger {
            background-color: #db4437;
            color: white;
        }

        .clinics-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 1.5rem;
        }

        .clinic-card {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .clinic-info {
            padding: 1rem;
        }

        .clinic-name {
            font-size: 1.2rem;
            margin-bottom: 0.5rem;
            color: #1a73e8;
        }

        .clinic-details {
            color: #666;
            margin-bottom: 1rem;
        }

        .clinic-contact {
            font-size: 0.9rem;
            color: #555;
            margin-bottom: 0.5rem;
        }

        .card-actions {
            display: flex;
            gap: 0.5rem;
            padding: 1rem;
            background-color: #f8f9fa;
        }

        form {
            display: inline;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Manage Clinics</h1>
            <div>
                <a href="dashboard.php" class="btn btn-primary">Back to Dashboard</a>
                <a href="add_clinic.php" class="btn btn-primary">Add New Clinic</a>
            </div>
        </div>

        <div class="clinics-grid">
            <?php
            $result = $conn->query("
                SELECT c.*, a.street_address, a.city, a.state, a.postal_code 
                FROM clinics c 
                LEFT JOIN clinic_addresses a ON c.address_id = a.address_id
                ORDER BY c.clinic_name ASC
            ");

            while ($clinic = $result->fetch_assoc()) {
                ?>
                <div class="clinic-card">
                    <div class="clinic-info">
                        <h3 class="clinic-name">
                            <?php echo htmlspecialchars($clinic['clinic_name']); ?>
                        </h3>
                        <div class="clinic-contact">
                            <p>📞 <?php echo htmlspecialchars($clinic['phone']); ?></p>
                            <?php if (!empty($clinic['email'])): ?>
                                <p>✉️ <?php echo htmlspecialchars($clinic['email']); ?></p>
                            <?php endif; ?>
                        </div>
                        <div class="clinic-details">
                            <p>📍 <?php 
                                echo htmlspecialchars($clinic['street_address']) . ", " . 
                                     htmlspecialchars($clinic['city']) . ", " . 
                                     htmlspecialchars($clinic['state']) . " " . 
                                     htmlspecialchars($clinic['postal_code']); 
                            ?></p>
                        </div>
                    </div>

                    <div class="card-actions">
                        <a href="edit_clinic.php?id=<?php echo $clinic['clinic_id']; ?>" 
                           class="btn btn-primary">Edit</a>
                        <form method="POST" onsubmit="return confirm('Are you sure you want to delete this clinic?');">
                            <input type="hidden" name="clinic_id" value="<?php echo $clinic['clinic_id']; ?>">
                            <button type="submit" name="delete" class="btn btn-danger">Delete</button>
                        </form>
                    </div>
                </div>
                <?php
            }
            ?>
        </div>
    </div>
</body>
</html>
<?php $conn->close(); ?>