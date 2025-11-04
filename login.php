<?php
require 'db.php';
session_start();
$err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $pass = $_POST['password'];

    $stmt = $conn->prepare("SELECT id, name, email, password, role FROM users WHERE email = ?");
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($user = $result->fetch_assoc()) {
        if (password_verify($pass, $user['password'])) {
            $_SESSION['user'] = [
                'id' => $user['id'],
                'name' => $user['name'],
                'email' => $user['email'],
                'role' => $user['role']
            ];
            header("Location: index.php");
            exit;
        }
    }
    $err = 'Invalid email or password';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login – CareerBoost</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="flex items-center justify-center min-h-screen bg-gradient-to-br from-purple-600 to-pink-500">
<div class="bg-white p-8 rounded-xl shadow-lg w-full max-w-md">
  <h2 class="text-2xl font-bold text-center mb-6 text-purple-700">Welcome Back</h2>
  <?php if ($err): ?>
    <p class="text-red-500 text-center mb-4"><?= htmlspecialchars($err) ?></p>
  <?php endif; ?>
  <form method="POST" class="space-y-4">
    <input name="email" type="email" placeholder="Email" required class="w-full p-3 border rounded-lg">
    <input name="password" type="password" placeholder="Password" required class="w-full p-3 border rounded-lg">
    <button class="w-full bg-purple-600 text-white py-3 rounded-lg hover:bg-purple-700 font-semibold">Login</button>
  </form>
  <p class="text-center mt-4 text-sm">
    No account? <a href="register.php" class="text-purple-600 font-medium hover:underline">Register</a>
  </p>
</div>
</body>
</html>