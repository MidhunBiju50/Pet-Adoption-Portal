<?php
session_start();
$conn = new mysqli("localhost", "root", "", "pet_adoption_portal");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$pet = null;
$owner = null;

// Accept both 'id' and 'pet_id' parameters for compatibility
if (isset($_GET['id'])) {
    $pet_id = intval($_GET['id']);
} elseif (isset($_GET['pet_id'])) {
    $pet_id = intval($_GET['pet_id']);
} else {
    $pet_id = 0;
}
if ($pet_id > 0) {
    // Get pet info with address and primary image
    $stmt = $conn->prepare("
        SELECT p.*, a.street, a.city, a.state, a.postal_code, a.country,
               pi.image_path, u.fname as owner_fname, u.lname as owner_lname,
               u.email as owner_email, u.phone as owner_phone
        FROM pets p 
        LEFT JOIN address a ON p.address_id = a.address_id 
        LEFT JOIN users u ON p.owner_id = u.user_id
        LEFT JOIN (
            SELECT pet_id, image_path
            FROM (
                SELECT pet_id, image_path,
                       ROW_NUMBER() OVER (PARTITION BY pet_id ORDER BY image_id) as rn
                FROM pet_images
                WHERE is_primary = TRUE
            ) t
            WHERE rn = 1
        ) pi ON p.pet_id = pi.pet_id
        WHERE p.pet_id = ?
    ");
    $stmt->bind_param("i", $pet_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $pet = $result->fetch_assoc();
    $stmt->close();
}


$conn->close();

// Get appropriate icon based on pet type
$typeIcons = [
    'dog' => '🐕',
    'cat' => '🐱',
    'bird' => '🦜',
    'fish' => '🐠'
];

$statusColors = [
    'Available' => 'bg-green-100 text-green-800',
    'Pending' => 'bg-yellow-100 text-yellow-800',
    'Adopted' => 'bg-red-100 text-red-800'
];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pet ? htmlspecialchars($pet['name']) : 'Pet' ?> | PetConnect</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
    <div class="min-h-screen">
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

        <?php if ($pet): ?>
        <main class="py-8">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="bg-white rounded-lg shadow overflow-hidden">
                    <div class="md:flex">
                        <!-- Pet Image -->
                  <div class="md:flex-shrink-0 md:w-1/2">
    <?php if (!empty($pet['image_path'])): ?>
        <img class="h-96 w-full object-cover"
             src="<?php echo htmlspecialchars($pet['image_path']); ?>"
             alt="<?php echo htmlspecialchars($pet['name']); ?>">
    <?php else: ?>
        <img class="h-96 w-full object-cover"
             src="/images/no-image.png"
             alt="No image available">
    <?php endif; ?>
</div>

       



                        <!-- Pet Information -->
                        <div class="p-8 md:w-1/2">
                            <div class="flex items-center justify-between">
                                <h1 class="text-3xl font-bold text-gray-900">
                                    <?= htmlspecialchars($pet['name']) ?> 
                                    <span class="text-2xl"><?= $typeIcons[$pet['type']] ?? '🐾' ?></span>
                                </h1>
                                <span class="px-3 py-1 rounded-full text-sm font-semibold <?= $statusColors[$pet['status']] ?>">
                                    <?= htmlspecialchars($pet['status']) ?>
                                </span>
                            </div>

                            <div class="mt-6 space-y-4">
                                <div class="flex items-center">
                                    <span class="text-gray-500 w-24">Breed:</span>
                                    <span class="text-gray-900"><?= htmlspecialchars($pet['breed']) ?></span>
                                </div>
                                <div class="flex items-center">
                                    <span class="text-gray-500 w-24">Age:</span>
                                    <span class="text-gray-900"><?= htmlspecialchars($pet['age']) ?></span>
                                </div>
                                <div class="flex items-center">
                                    <span class="text-gray-500 w-24">Gender:</span>
                                    <span class="text-gray-900"><?= htmlspecialchars(ucfirst($pet['gender'])) ?></span>
                                </div>
                                <div class="flex items-center">
                                    <span class="text-gray-500 w-24">Vaccinated:</span>
                                    <span class="text-gray-900"><?= $pet['vaccinated'] ? 'Yes ✓' : 'No ✗' ?></span>
                                </div>
                            </div>

                            <div class="mt-6">
                                <h3 class="text-lg font-semibold text-gray-900">About</h3>
                                <p class="mt-2 text-gray-600"><?= nl2br(htmlspecialchars($pet['description'])) ?></p>
                            </div>

                            <?php if ($pet['status'] === 'Available'): ?>
                            <div class="mt-8">
                                <?php if (isset($_SESSION['user_id'])): ?>
                                    <a href="adopt.php?pet_id=<?= $pet['pet_id'] ?>" 
                                       class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                        Request to Adopt
                                    </a>
                                <?php else: ?>
                                    <a href="login.php" 
                                       class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                        Login to Adopt
                                    </a>
                                <?php endif; ?>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Location Section -->
                    <div class="border-t border-gray-200 px-8 py-6">
                        <h3 class="text-lg font-semibold text-gray-900">Location</h3>
                        <address class="mt-2 text-gray-600 not-italic">
                            <?= htmlspecialchars($pet['street']) ?><br>
                            <?= htmlspecialchars($pet['city']) ?>, <?= htmlspecialchars($pet['state']) ?> <?= htmlspecialchars($pet['postal_code']) ?><br>
                            <?= htmlspecialchars($pet['country']) ?>
                        </address>
                    </div>

                    <?php if ($pet['owner_id']): ?>
                    <!-- Owner Information -->
                    <div class="border-t border-gray-200 px-8 py-6">
                        <h3 class="text-lg font-semibold text-gray-900">Current Owner</h3>
                        <div class="mt-2 text-gray-600">
                            <p><?= htmlspecialchars($pet['owner_fname'] . ' ' . $pet['owner_lname']) ?></p>
                            <p>Email: <?= htmlspecialchars($pet['owner_email']) ?></p>
                            <p>Phone: <?= htmlspecialchars($pet['owner_phone']) ?></p>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </main>
        <?php else: ?>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 text-center">
            <div class="bg-white rounded-lg shadow overflow-hidden p-8">
                <h2 class="text-2xl font-bold text-gray-900">Pet Not Found</h2>
                <p class="mt-2 text-gray-600">Sorry, we couldn't find the pet you're looking for.</p>
                <a href="index.php" class="mt-4 inline-block text-blue-600 hover:text-blue-800">← Back to Home</a>
            </div>
        </div>
        <?php endif; ?>
    </div>
</body>
</html>
