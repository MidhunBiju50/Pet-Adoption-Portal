<?php
session_start();
$error = "";
$success = "";

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $conn = new mysqli("localhost", "root", "", "pet_adoption_portal");

    // Check connection
    if ($conn->connect_error) {
        die("❌ Connection failed: " . $conn->connect_error);
    }

    // Get form data
    $fname      = $_POST['fname'];
    $lname      = $_POST['lname'];
    $email      = $_POST['email'];
    $phone      = $_POST['phone'];
    $user_type  = $_POST['user_type'];
    $password   = $_POST['password'];
    $confirm_pw = $_POST['confirm_password'];
    if(!filter_var(value: $email, filter: FILTER_VALIDATE_EMAIL)){
      $error = " ENTER VALIDE EMAIL";
    }
    // Password match validation
    elseif ($password !== $confirm_pw) {
        $error = "❌ Passwords do not match.";
    } else {
        // Check for duplicate email
        $check_email = $conn->prepare("SELECT user_id FROM user WHERE email = ?");
        $check_email->bind_param("s", $email);
        $check_email->execute();
        $check_email->store_result();

        if ($check_email->num_rows > 0) {
            $error = "❌ Email already registered.";
        } else {
            // Hash password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            // Insert user
            $stmt = $conn->prepare("INSERT INTO user (fname, lname, email, phone, role, password) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssssss", $fname, $lname, $email, $phone, $user_type, $hashed_password);

            if ($stmt->execute()) {
                $success = "✅ Registration successful! <a href='login.php'>Login now</a>";
            } else {
                $error = "❌ Error: " . $stmt->error;
            }

            $stmt->close();
        }

        $check_email->close();
    }

    $conn->close();
}
?>

<!-- HTML Registration Form -->
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Register | PetConnect</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <style>
    * { box-sizing: border-box; font-family: 'Segoe UI', sans-serif; margin: 0; padding: 0; }
    body {
      background: linear-gradient(135deg, #e0f2ff, #f7fbff);
      display: flex; justify-content: center; align-items: center;
      height: 100vh;
    }
    .register-container {
      background: white;
      padding: 40px 30px;
      border-radius: 10px;
      box-shadow: 0 0 20px rgba(0,0,0,0.1);
      width: 100%; max-width: 450px;
    }
    .register-container h2 {
      margin-bottom: 20px;
      color: #1a73e8;
      text-align: center;
    }
    .register-container input, .register-container select {
      width: 100%; padding: 12px; margin: 10px 0;
      border: 1px solid #ccc; border-radius: 6px;
    }
    .register-container button {
      background-color: #1a73e8;
      color: white;
      border: none;
      padding: 12px;
      width: 100%;
      border-radius: 6px;
      font-size: 16px;
      margin-top: 10px;
      cursor: pointer;
    }
    .register-container button:hover { background-color: #1766cc; }
    .register-container p {
      font-size: 14px; margin-top: 15px; text-align: center;
    }
    .register-container a { color: #1a73e8; text-decoration: none; }
    .message {
      margin: 10px 0;
      padding: 10px;
      border-radius: 6px;
      font-size: 14px;
      text-align: center;
    }
    .success { background-color: #d4edda; color: #155724; }
    .error   { background-color: #f8d7da; color: #721c24; }
  </style>
</head>
<body>
  <div class="register-container">
    <h2>Create an Account</h2>

    <?php if (!empty($success)): ?>
      <div class="message success"><?= $success ?></div>
    <?php elseif (!empty($error)): ?>
      <div class="message error"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST" action="">
      <input type="text" name="fname" placeholder="First Name" required />
      <input type="text" name="lname" placeholder="Last Name" required />
      <input type="email" name="email" placeholder="Email Address" required />
      <input type="tel" name="phone" placeholder="Phone Number" required pattern="[0-9]{10}" minlength="10" maxlength="10" title="Enter a 10-digit phone number" />
      <select name="user_type" required>
        <option value="">Select Role</option>
        <option value="adopter">Adopter</option>
        <option value="owner">Pet Owner</option>
        <option value="admin">Admin</option>
      </select>
      <input type="password" name="password" placeholder="Password" required />
      <input type="password" name="confirm_password" placeholder="Confirm Password" required />
      <button type="submit">Register</button>
    </form>

    <p>Already have an account? <a href="login.php">Login here</a></p>
    <p><a href="index.php">← Back to Home</a></p>
  </div>
</body>
</html>
