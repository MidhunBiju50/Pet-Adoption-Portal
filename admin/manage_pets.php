<?php
require_once 'check_admin.php';
checkAdmin();
require_once '../db_connect.php';

// Handle Delete Action
if (isset($_POST['delete']) && isset($_POST['pet_id'])) {
    $pet_id = (int)$_POST['pet_id'];
    $conn->query("DELETE FROM pets WHERE pet_id = $pet_id");
    header("Location: manage_pets.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Pets | Admin Dashboard</title>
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

        .pets-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 1.5rem;
        }

        .pet-card {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .pet-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }

        .pet-info {
            padding: 1rem;
        }

        .pet-name {
            font-size: 1.2rem;
            margin-bottom: 0.5rem;
        }

        .pet-details {
            color: #666;
            margin-bottom: 1rem;
        }

        .card-actions {
            display: flex;
            gap: 0.5rem;
            padding: 1rem;
            background-color: #f8f9fa;
        }

        .status-badge {
            display: inline-block;
            padding: 0.25rem 0.5rem;
            border-radius: 3px;
            font-size: 0.8rem;
            font-weight: 500;
            color: white;
        }

        .status-available { background-color: #34a853; }
        .status-pending { background-color: #fbbc05; }
        .status-adopted { background-color: #1a73e8; }

        form {
            display: inline;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Manage Pets</h1>
            <div>
                <a href="dashboard.php" class="btn btn-primary">Back to Dashboard</a>
                <a href="add_pet.php" class="btn btn-primary">Add New Pet</a>
            </div>
        </div>

        <div class="pets-grid">
            <?php
            $result = $conn->query("
                SELECT p.*, pi.image_path 
                FROM pets p 
                LEFT JOIN pet_images pi ON p.pet_id = pi.pet_id AND pi.is_primary = 1
                ORDER BY p.created_at DESC
            ");

            while ($pet = $result->fetch_assoc()) {
                $statusClass = 'status-' . strtolower($pet['status']);
                ?>
                <div class="pet-card">
                    <img src="../<?php echo htmlspecialchars($pet['image_path'] ?? 'images/pet-placeholder.jpg'); ?>" 
                         alt="<?php echo htmlspecialchars($pet['name']); ?>" 
                         class="pet-image">
                    
                    <div class="pet-info">
                        <h3 class="pet-name">
                            <?php echo htmlspecialchars($pet['name']); ?>
                            <span class="status-badge <?php echo $statusClass; ?>">
                                <?php echo htmlspecialchars($pet['status']); ?>
                            </span>
                        </h3>
                        <div class="pet-details">
                            <p>Type: <?php echo htmlspecialchars($pet['type']); ?></p>
                            <p>Breed: <?php echo htmlspecialchars($pet['breed']); ?></p>
                            <p>Age: <?php echo htmlspecialchars($pet['age']); ?></p>
                        </div>
                    </div>

                    <div class="card-actions">
                        <a href="edit_pet.php?id=<?php echo $pet['pet_id']; ?>" 
                           class="btn btn-primary">Edit</a>
                        <form method="POST" onsubmit="return confirm('Are you sure you want to delete this pet?');">
                            <input type="hidden" name="pet_id" value="<?php echo $pet['pet_id']; ?>">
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
