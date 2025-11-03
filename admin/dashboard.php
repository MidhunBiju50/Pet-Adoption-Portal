<?php
require_once 'check_admin.php';
checkAdmin();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | PetConnect</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            background-color: #f5f5f5;
        }

        .admin-header {
            background-color: #db4437;
            color: white;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .admin-header h1 {
            font-size: 1.5rem;
        }

        .header-actions a {
            color: white;
            text-decoration: none;
            margin-left: 1rem;
        }

        .dashboard-container {
            padding: 2rem;
            max-width: 1200px;
            margin: 0 auto;
        }

        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-top: 2rem;
        }

        .dashboard-card {
            background: white;
            border-radius: 10px;
            padding: 1.5rem;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }

        .card-title {
            font-size: 1.2rem;
            color: #333;
        }

        .card-actions {
            display: flex;
            gap: 0.5rem;
        }

        .btn {
            padding: 0.5rem 1rem;
            border-radius: 5px;
            text-decoration: none;
            font-weight: 500;
            font-size: 0.9rem;
            cursor: pointer;
            border: none;
        }

        .btn-primary {
            background-color: #1a73e8;
            color: white;
        }

        .btn-secondary {
            background-color: #34a853;
            color: white;
        }

        .btn-danger {
            background-color: #db4437;
            color: white;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 1rem;
            margin-bottom: 1rem;
        }

        .stat-card {
            background: #f8f9fa;
            padding: 1rem;
            border-radius: 5px;
            text-align: center;
        }

        .stat-number {
            font-size: 1.5rem;
            font-weight: bold;
            color: #1a73e8;
        }

        .stat-label {
            font-size: 0.9rem;
            color: #666;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1rem;
        }

        th, td {
            padding: 0.75rem;
            text-align: left;
            border-bottom: 1px solid #eee;
        }

        th {
            background-color: #f8f9fa;
            font-weight: 500;
        }
    </style>
</head>
<body>
    <header class="admin-header">
        <h1>PetConnect Admin Dashboard</h1>
        <div class="header-actions">
            <a href="../index.php">Back to Site</a>
            <a href="../logout.php">Logout</a>
        </div>
    </header>

    <div class="dashboard-container">
        <div class="stats">
            <?php
            require_once '../db_connect.php';

            // Get counts
            $petCount = $conn->query("SELECT COUNT(*) as count FROM pets")->fetch_assoc()['count'];
            $clinicCount = $conn->query("SELECT COUNT(*) as count FROM clinics")->fetch_assoc()['count'];
            $pendingAdoptions = $conn->query("SELECT COUNT(*) as count FROM adoption_requests WHERE status='Pending'")->fetch_assoc()['count'];
            ?>
            <div class="stat-card">
                <div class="stat-number"><?php echo $petCount; ?></div>
                <div class="stat-label">Total Pets</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $clinicCount; ?></div>
                <div class="stat-label">Total Clinics</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $pendingAdoptions; ?></div>
                <div class="stat-label">Pending Adoptions</div>
            </div>
        </div>

        <div class="dashboard-grid">
            <!-- Pets Management -->
            <div class="dashboard-card">
                <div class="card-header">
                    <h2 class="card-title">Pets Management</h2>
                    <div class="card-actions">
                        <a href="manage_pets.php" class="btn btn-primary">Manage</a>
                        <a href="add_pet.php" class="btn btn-secondary">Add New</a>
                    </div>
                </div>
                <table>
                    <tr>
                        <th>Recent Pets</th>
                        <th>Status</th>
                    </tr>
                    <?php
                    $recentPets = $conn->query("SELECT name, status FROM pets ORDER BY created_at DESC LIMIT 3");
                    while ($pet = $recentPets->fetch_assoc()) {
                        echo "<tr><td>" . htmlspecialchars($pet['name']) . "</td><td>" . htmlspecialchars($pet['status']) . "</td></tr>";
                    }
                    ?>
                </table>
            </div>

            <!-- Clinics Management -->
            <div class="dashboard-card">
                <div class="card-header">
                    <h2 class="card-title">Clinics Management</h2>
                    <div class="card-actions">
                        <a href="manage_clinics.php" class="btn btn-primary">Manage</a>
                        <a href="add_clinic.php" class="btn btn-secondary">Add New</a>
                    </div>
                </div>
                <table>
                    <tr>
                        <th>Recent Clinics</th>
                        <th>Location</th>
                    </tr>
                    <?php
                    $recentClinics = $conn->query("
                        SELECT c.clinic_name, a.city 
                        FROM clinics c 
                        JOIN clinic_addresses a ON c.address_id = a.address_id 
                        LIMIT 3
                    ");
                    while ($clinic = $recentClinics->fetch_assoc()) {
                        echo "<tr><td>" . htmlspecialchars($clinic['clinic_name']) . "</td><td>" . htmlspecialchars($clinic['city']) . "</td></tr>";
                    }
                    ?>
                </table>
            </div>

            <!-- Adoption Requests -->
            <div class="dashboard-card">
                <div class="card-header">
                    <h2 class="card-title">Adoption Requests</h2>
                    <div class="card-actions">
                        <a href="manage_adoptions.php" class="btn btn-primary">View All</a>
                    </div>
                </div>
                <table>
                    <tr>
                        <th>Pet</th>
                        <th>Status</th>
                    </tr>
                    <?php
                    $recentAdoptions = $conn->query("
                        SELECT p.name, ar.status 
                        FROM adoption_requests ar 
                        JOIN pets p ON ar.pet_id = p.pet_id 
                        ORDER BY ar.request_date DESC 
                        LIMIT 3
                    ");
                    while ($adoption = $recentAdoptions->fetch_assoc()) {
                        echo "<tr><td>" . htmlspecialchars($adoption['name']) . "</td><td>" . htmlspecialchars($adoption['status']) . "</td></tr>";
                    }
                    ?>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
<?php $conn->close(); ?>
