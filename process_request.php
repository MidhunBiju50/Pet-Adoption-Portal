<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "pet_adoption_portal");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$request_id = isset($_GET['request_id']) ? intval($_GET['request_id']) : 0;
$action = isset($_GET['action']) ? $_GET['action'] : '';
$user_id = $_SESSION['user_id'];

if ($request_id > 0 && ($action === 'approve' || $action === 'reject')) {
    // First verify that the logged-in user owns the pet
    $stmt = $conn->prepare("
        SELECT p.pet_id, p.owner_id 
        FROM adoption_requests ar
        JOIN pets p ON ar.pet_id = p.pet_id
        WHERE ar.request_id = ? AND p.owner_id = ?
    ");
    $stmt->bind_param("ii", $request_id, $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 1) {
        $pet = $result->fetch_assoc();
        
        // Start transaction
        $conn->begin_transaction();
        
        try {
            // Update request status
            $new_status = ($action === 'approve') ? 'Approved' : 'Rejected';
            $stmt = $conn->prepare("
                UPDATE adoption_requests 
                SET status = ?, decision_date = CURRENT_TIMESTAMP 
                WHERE request_id = ?
            ");
            $stmt->bind_param("si", $new_status, $request_id);
            $stmt->execute();

            if ($action === 'approve') {
                // Update pet status to Adopted
                $stmt = $conn->prepare("UPDATE pets SET status = 'Adopted' WHERE pet_id = ?");
                $stmt->bind_param("i", $pet['pet_id']);
                $stmt->execute();

                // Reject all other pending requests for this pet
                $stmt = $conn->prepare("
                    UPDATE adoption_requests 
                    SET status = 'Rejected', decision_date = CURRENT_TIMESTAMP
                    WHERE pet_id = ? AND request_id != ? AND status = 'Pending'
                ");
                $stmt->bind_param("ii", $pet['pet_id'], $request_id);
                $stmt->execute();
            }

            // Commit transaction
            $conn->commit();
            header("Location: adoption_requests.php?success=true");
            exit();

        } catch (Exception $e) {
            // Rollback on error
            $conn->rollback();
            header("Location: adoption_requests.php?error=true");
            exit();
        }
    }
}

$conn->close();
header("Location: adoption_requests.php");
exit();
