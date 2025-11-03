<?php
require_once 'check_admin.php';
checkAdmin();
require_once '../db_connect.php';

// Handle status updates
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['request_id']) && isset($_POST['action'])) {
    $request_id = (int)$_POST['request_id'];
    $action = $_POST['action'];
    $notes = isset($_POST['notes']) ? $conn->real_escape_string($_POST['notes']) : '';
    
    if ($action === 'approve' || $action === 'reject') {
        $status = ($action === 'approve') ? 'Approved' : 'Rejected';
        
        // Update adoption request
        $stmt = $conn->prepare("UPDATE adoption_requests SET status = ?, decision_date = NOW(), notes = ? WHERE request_id = ?");
        $stmt->bind_param("ssi", $status, $notes, $request_id);
        $stmt->execute();
        
        // If approved, update pet status to Adopted
        if ($action === 'approve') {
            $stmt = $conn->prepare("
                UPDATE pets p 
                JOIN adoption_requests ar ON p.pet_id = ar.pet_id 
                SET p.status = 'Adopted' 
                WHERE ar.request_id = ?
            ");
            $stmt->bind_param("i", $request_id);
            $stmt->execute();
        }
        
        header("Location: manage_adoptions.php");
        exit();
    }
}

// Get filter parameters
$status_filter = isset($_GET['status']) ? $_GET['status'] : '';
$date_filter = isset($_GET['date']) ? $_GET['date'] : '';

// Build query
$query = "
    SELECT ar.*, p.name as pet_name, p.type as pet_type, 
           u.fname, u.lname, u.email, u.phone
    FROM adoption_requests ar
    JOIN pets p ON ar.pet_id = p.pet_id
    JOIN users u ON ar.user_id = u.user_id
";

$where_conditions = array();
if ($status_filter) {
    $where_conditions[] = "ar.status = '" . $conn->real_escape_string($status_filter) . "'";
}
if ($date_filter) {
    $where_conditions[] = "DATE(ar.request_date) = '" . $conn->real_escape_string($date_filter) . "'";
}

if (!empty($where_conditions)) {
    $query .= " WHERE " . implode(" AND ", $where_conditions);
}

$query .= " ORDER BY ar.request_date DESC";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Adoption Requests | Admin Dashboard</title>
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

        .filters {
            background: white;
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 2rem;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .filters form {
            display: flex;
            gap: 1rem;
            align-items: center;
        }

        .request-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 1.5rem;
        }

        .request-card {
            background: white;
            border-radius: 10px;
            padding: 1.5rem;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .request-header {
            display: flex;
            justify-content: space-between;
            align-items: start;
            margin-bottom: 1rem;
        }

        .status-badge {
            padding: 0.25rem 0.75rem;
            border-radius: 15px;
            font-size: 0.875rem;
            font-weight: 500;
            color: white;
        }

        .status-Pending { background-color: #fbbc05; }
        .status-Approved { background-color: #34a853; }
        .status-Rejected { background-color: #ea4335; }

        .request-details {
            margin-bottom: 1rem;
        }

        .request-details p {
            margin: 0.5rem 0;
            color: #666;
        }

        .request-actions {
            display: flex;
            gap: 0.5rem;
            margin-top: 1rem;
        }

        .btn {
            padding: 0.5rem 1rem;
            border-radius: 5px;
            text-decoration: none;
            font-weight: 500;
            cursor: pointer;
            border: none;
            font-size: 0.9rem;
        }

        .btn-primary {
            background-color: #1a73e8;
            color: white;
        }

        .btn-approve {
            background-color: #34a853;
            color: white;
        }

        .btn-reject {
            background-color: #ea4335;
            color: white;
        }

        .notes-input {
            width: 100%;
            padding: 0.5rem;
            margin-top: 0.5rem;
            border: 1px solid #ddd;
            border-radius: 4px;
            resize: vertical;
        }

        select, input[type="date"] {
            padding: 0.5rem;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 0.9rem;
        }

        .date-info {
            color: #666;
            font-size: 0.9rem;
            margin-top: 0.5rem;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Manage Adoption Requests</h1>
            <a href="dashboard.php" class="btn btn-primary">Back to Dashboard</a>
        </div>

        <div class="filters">
            <form method="GET">
                <select name="status">
                    <option value="">All Statuses</option>
                    <option value="Pending" <?php echo $status_filter === 'Pending' ? 'selected' : ''; ?>>Pending</option>
                    <option value="Approved" <?php echo $status_filter === 'Approved' ? 'selected' : ''; ?>>Approved</option>
                    <option value="Rejected" <?php echo $status_filter === 'Rejected' ? 'selected' : ''; ?>>Rejected</option>
                </select>
                <input type="date" name="date" value="<?php echo $date_filter; ?>">
                <button type="submit" class="btn btn-primary">Filter</button>
                <a href="manage_adoptions.php" class="btn btn-primary">Clear Filters</a>
            </form>
        </div>

        <div class="request-grid">
            <?php
            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    $status_class = "status-" . $row['status'];
                    ?>
                    <div class="request-card">
                        <div class="request-header">
                            <h3><?php echo htmlspecialchars($row['pet_name']); ?> (<?php echo htmlspecialchars($row['pet_type']); ?>)</h3>
                            <span class="status-badge <?php echo $status_class; ?>">
                                <?php echo htmlspecialchars($row['status']); ?>
                            </span>
                        </div>

                        <div class="request-details">
                            <p><strong>Requester:</strong> <?php echo htmlspecialchars($row['fname'] . ' ' . $row['lname']); ?></p>
                            <p><strong>Contact:</strong> <?php echo htmlspecialchars($row['email']); ?></p>
                            <?php if ($row['phone']): ?>
                                <p><strong>Phone:</strong> <?php echo htmlspecialchars($row['phone']); ?></p>
                            <?php endif; ?>
                            
                            <div class="date-info">
                                <p>Requested: <?php echo date('M j, Y g:i A', strtotime($row['request_date'])); ?></p>
                                <?php if ($row['decision_date']): ?>
                                    <p>Decision made: <?php echo date('M j, Y g:i A', strtotime($row['decision_date'])); ?></p>
                                <?php endif; ?>
                            </div>

                            <?php if ($row['notes']): ?>
                                <p><strong>Notes:</strong> <?php echo htmlspecialchars($row['notes']); ?></p>
                            <?php endif; ?>
                        </div>

                        <?php if ($row['status'] === 'Pending'): ?>
                            <div class="request-actions">
                                <form method="POST" onsubmit="return confirm('Are you sure you want to approve this request?');">
                                    <input type="hidden" name="request_id" value="<?php echo $row['request_id']; ?>">
                                    <input type="hidden" name="action" value="approve">
                                    <textarea name="notes" class="notes-input" placeholder="Add notes (optional)"></textarea>
                                    <button type="submit" class="btn btn-approve">Approve</button>
                                </form>

                                <form method="POST" onsubmit="return confirm('Are you sure you want to reject this request?');">
                                    <input type="hidden" name="request_id" value="<?php echo $row['request_id']; ?>">
                                    <input type="hidden" name="action" value="reject">
                                    <textarea name="notes" class="notes-input" placeholder="Add rejection reason (optional)"></textarea>
                                    <button type="submit" class="btn btn-reject">Reject</button>
                                </form>
                            </div>
                        <?php endif; ?>
                    </div>
                    <?php
                }
            } else {
                echo "<p>No adoption requests found.</p>";
            }
            $conn->close();
            ?>
        </div>
    </div>
</body>
</html>
