<?php
require 'db.php';
$err = ''; $isReg = true;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $pass = $_POST['password'];

    if (strlen($pass) < 8) {
        $err = 'Password must be ≥8 characters';
    } else {
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $err = 'Email already exists';
        } else {
            $hash = password_hash($pass, PASSWORD_BCRYPT);
            $ins = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
            $ins->bind_param('sss', $name, $email, $hash);

            if ($ins->execute()) {
                // AUTO-LOGIN AFTER REGISTER
                $_SESSION['user'] = [
                    'id' => $ins->insert_id,
                    'name' => $name,
                    'email' => $email,
                    'role' => 'user'
                ];
                header("Location: index.php?registered=1");
                exit;
            } else {
                $err = 'Registration failed';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Register – CareerBoost</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="flex items-center justify-center min-h-screen bg-gradient-to-r from-indigo-500 to-purple-600">
<div class="bg-white p-8 rounded-xl shadow-lg w-full max-w-md">
  <h2 class="text-2xl font-bold text-center mb-6 text-indigo-700">Create Account</h2>
  <?php if ($err): ?>
    <p class="text-red-500 text-center mb-4"><?= htmlspecialchars($err) ?></p>
  <?php endif; ?>
  <form method="POST" class="space-y-4">
    <input name="name" placeholder="Full Name" required class="w-full p-3 border rounded-lg">
    <input name="email" type="email" placeholder="Email" required class="w-full p-3 border rounded-lg">
    <input name="password" type="password" placeholder="Password (min 8)" minlength="8" required class="w-full p-3 border rounded-lg">
    <button class="w-full bg-indigo-600 text-white py-3 rounded-lg hover:bg-indigo-700 font-semibold">Register</button>
  </form>
  <p class="text-center mt-4 text-sm">
    Already have an account? <a href="login.php" class="text-indigo-600 font-medium hover:underline">Login</a>
  </p>
</div>
</body>
</html>