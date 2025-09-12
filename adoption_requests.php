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

$user_id = $_SESSION['user_id'];

// Get requests made by the user with complete pet details
$stmt = $conn->prepare("
    SELECT 
        -- Request Details
        ar.request_id,
        ar.status as request_status,
        ar.request_date,
        ar.decision_date,
        ar.notes,
        -- Pet Details
        p.pet_id,
        p.name as pet_name,
        p.type as pet_type,
        p.breed,
        p.age,
        p.gender,
        p.description as pet_description,
        p.status as pet_status,
        p.vaccinated,
        p.created_at as pet_listed_date,
        -- Image
        pi.image_path,
        -- Owner Details
        u.fname as owner_fname,
        u.lname as owner_lname,
        u.email as owner_email,
        u.phone as owner_phone,
        -- Address Details
        a.street,
        a.city,
        a.state,
        a.postal_code,
        a.country
    FROM adoption_requests ar
    JOIN pets p ON ar.pet_id = p.pet_id
    LEFT JOIN users u ON p.owner_id = u.user_id
    LEFT JOIN address a ON p.address_id = a.address_id
    LEFT JOIN (
        SELECT pet_id, image_path 
        FROM pet_images 
        WHERE is_primary = TRUE
    ) pi ON p.pet_id = pi.pet_id
    WHERE ar.user_id = ?
    ORDER BY ar.request_date DESC
");

$stmt->bind_param("i", $user_id);
$stmt->execute();
$my_requests = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// Get requests for pets owned by the user
$stmt = $conn->prepare("
    SELECT 
        ar.request_id,
        ar.status as request_status,
        ar.request_date,
        ar.decision_date,
        ar.notes,
        p.pet_id,
        p.name as pet_name,
        p.type as pet_type,
        p.breed,
        pi.image_path,
        u.fname as requester_fname,
        u.lname as requester_lname,
        u.email as requester_email,
        u.phone as requester_phone
    FROM adoption_requests ar
    JOIN pets p ON ar.pet_id = p.pet_id
    JOIN users u ON ar.user_id = u.user_id
    LEFT JOIN (
        SELECT pet_id, image_path 
        FROM pet_images 
        WHERE is_primary = TRUE
    ) pi ON p.pet_id = pi.pet_id
    WHERE p.owner_id = ?
    ORDER BY ar.request_date DESC
");

$stmt->bind_param("i", $user_id);
$stmt->execute();
$requests_received = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

$conn->close();

// Status color classes for Tailwind
$statusColors = [
    'Pending' => 'bg-yellow-100 text-yellow-800',
    'Approved' => 'bg-green-100 text-green-800',
    'Rejected' => 'bg-red-100 text-red-800'
];

// Pet type icons
$typeIcons = [
    'dog' => '🐕',
    'cat' => '🐱',
    'bird' => '🦜',
    'fish' => '🐠'
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Adoption Requests | PetConnect</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
    <!-- Navigation Bar -->
    <nav class="bg-white shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="index.php" class="text-2xl font-bold text-blue-600">🐾 PetConnect</a>
                </div>
            </div>
        </div>
    </nav>

    <main class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- My Requests Section -->
            <div class="bg-white rounded-lg shadow overflow-hidden mb-8">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-xl font-semibold text-gray-800">My Adoption Requests</h2>
                </div>
                <div class="divide-y divide-gray-200">
                    <?php if (empty($my_requests)): ?>
                        <p class="p-6 text-gray-500 text-center">You haven't made any adoption requests yet.</p>
                    <?php else: ?>
                        <?php foreach ($my_requests as $request): ?>
                            <div class="p-6">
                                <div class="md:flex">
                                    <!-- Pet Image -->
                                    <div class="md:flex-shrink-0">
                                        <img class="h-48 w-48 object-cover rounded-lg" 
                                             src="<?= htmlspecialchars($request['image_path']) ?>" 
                                             alt="<?= htmlspecialchars($request['pet_name']) ?>">
                                    </div>
                                    <!-- Request Details -->
                                    <div class="mt-4 md:mt-0 md:ml-6">
                                        <!-- Request Status Header -->
                                        <div class="flex items-center justify-between">
                                            <h3 class="text-lg font-medium text-gray-900">
                                                <?= htmlspecialchars($request['pet_name']) ?>
                                                <span class="text-2xl"><?= $typeIcons[$request['pet_type']] ?? '🐾' ?></span>
                                            </h3>
                                            <span class="px-3 py-1 rounded-full text-sm font-semibold <?= $statusColors[$request['request_status']] ?>">
                                                <?= htmlspecialchars($request['request_status']) ?>
                                            </span>
                                        </div>

                                        <!-- Pet Details -->
                                        <div class="mt-4 grid grid-cols-2 gap-4 text-sm">
                                            <div>
                                                <p class="text-gray-500">Type: <span class="text-gray-900"><?= htmlspecialchars(ucfirst($request['pet_type'])) ?></span></p>
                                                <p class="text-gray-500">Breed: <span class="text-gray-900"><?= htmlspecialchars($request['breed']) ?></span></p>
                                                <p class="text-gray-500">Age: <span class="text-gray-900"><?= htmlspecialchars($request['age']) ?></span></p>
                                                <p class="text-gray-500">Gender: <span class="text-gray-900"><?= htmlspecialchars(ucfirst($request['gender'])) ?></span></p>
                                                <p class="text-gray-500">Vaccinated: <span class="text-gray-900"><?= $request['vaccinated'] ? 'Yes' : 'No' ?></span></p>
                                            </div>
                                            <div>
                                                <p class="text-gray-500">Request Date: <span class="text-gray-900"><?= date('M j, Y', strtotime($request['request_date'])) ?></span></p>
                                                <?php if ($request['decision_date']): ?>
                                                    <p class="text-gray-500">Decision Date: <span class="text-gray-900"><?= date('M j, Y', strtotime($request['decision_date'])) ?></span></p>
                                                <?php endif; ?>
                                                <p class="text-gray-500">Pet Listed: <span class="text-gray-900"><?= date('M j, Y', strtotime($request['pet_listed_date'])) ?></span></p>
                                            </div>
                                        </div>

                                        <!-- Pet Description -->
                                        <div class="mt-4">
                                            <p class="text-gray-500">Description:</p>
                                            <p class="mt-1 text-gray-900"><?= nl2br(htmlspecialchars($request['pet_description'])) ?></p>
                                        </div>

                                        <!-- Location Details -->
                                        <div class="mt-4">
                                            <p class="text-gray-500">Location:</p>
                                            <p class="text-gray-900">
                                                <?= htmlspecialchars($request['street']) ?>,<br>
                                                <?= htmlspecialchars($request['city']) ?>, 
                                                <?= htmlspecialchars($request['state']) ?> 
                                                <?= htmlspecialchars($request['postal_code']) ?>,<br>
                                                <?= htmlspecialchars($request['country']) ?>
                                            </p>
                                        </div>

                                        <!-- Request Message -->
                                        <div class="mt-4">
                                            <p class="text-gray-500">Your Request Message:</p>
                                            <p class="mt-1 text-gray-900"><?= nl2br(htmlspecialchars($request['notes'])) ?></p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Requests Received Section (if any) -->
            <?php if (!empty($requests_received)): ?>
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-xl font-semibold text-gray-800">Adoption Requests Received</h2>
                </div>
                <div class="divide-y divide-gray-200">
                    <?php foreach ($requests_received as $request): ?>
                        <div class="p-6">
                            <div class="md:flex">
                                <!-- Pet Image -->
                                <div class="md:flex-shrink-0">
                                    <img class="h-48 w-48 object-cover rounded-lg" 
                                         src="<?= htmlspecialchars($request['image_path']) ?>" 
                                         alt="<?= htmlspecialchars($request['pet_name']) ?>">
                                </div>
                                <!-- Request Details -->
                                <div class="mt-4 md:mt-0 md:ml-6">
                                    <div class="flex items-center justify-between">
                                        <h3 class="text-lg font-medium text-gray-900">
                                            <?= htmlspecialchars($request['pet_name']) ?>
                                            <span class="text-2xl"><?= $typeIcons[$request['pet_type']] ?? '🐾' ?></span>
                                        </h3>
                                        <span class="px-3 py-1 rounded-full text-sm font-semibold <?= $statusColors[$request['request_status']] ?>">
                                            <?= htmlspecialchars($request['request_status']) ?>
                                        </span>
                                    </div>
                                    <p class="mt-2 text-sm text-gray-500">
                                        From: <?= htmlspecialchars($request['requester_fname'] . ' ' . $request['requester_lname']) ?>
                                    </p>
                                    <p class="mt-1 text-sm text-gray-500">
                                        Contact: <?= htmlspecialchars($request['requester_email']) ?> | 
                                        <?= htmlspecialchars($request['requester_phone']) ?>
                                    </p>
                                    <p class="mt-1 text-sm text-gray-500">
                                        Requested on: <?= date('M j, Y', strtotime($request['request_date'])) ?>
                                    </p>
                                    <div class="mt-2 text-sm text-gray-700">
                                        <strong>Their message:</strong><br>
                                        <?= nl2br(htmlspecialchars($request['notes'])) ?>
                                    </div>
                                    <?php if ($request['request_status'] === 'Pending'): ?>
                                    <div class="mt-4 space-x-2">
                                        <a href="process_request.php?request_id=<?= $request['request_id'] ?>&action=approve" 
                                           class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-green-600 hover:bg-green-700">
                                            Approve
                                        </a>
                                        <a href="process_request.php?request_id=<?= $request['request_id'] ?>&action=reject" 
                                           class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-red-600 hover:bg-red-700">
                                            Reject
                                        </a>
                                    </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </main>
</body>
</html>
