<?php
session_start();
require_once 'db.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 6) {
        $message = 'Please enter valid details. Password must be at least 6 characters.';
    } else {
        $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $check->bind_param("s", $email);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $message = 'This email is already registered. Please login.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $role = 'customer';

            $stmt = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $name, $email, $hash, $role);

            if ($stmt->execute()) {
                $message = 'Account created successfully! You can now login.';
            } else {
                $message = 'Could not create account. Please try again.';
            }
            $stmt->close();
        }
        $check->close();
    }
}
?>

<!DOCTYPE html>

<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register | FoodFusion</title>
<link rel="stylesheet" href="auth.css">
</head>
<body>
<div class="auth-layout">
    <section class="auth-banner">
        <a class="logo" href="index.php">FoodFusion.</a>
        <h1>Good food.<br>Good mood.</h1>
        <p>Create your FoodFusion account and explore everyday meals, cloud kitchens and food for different lifestyles.</p>
    </section>

```
<main class="auth-main">
    <div class="auth-card">
        <h2>Create account</h2>
        <p class="subtext">Join FoodFusion and discover your next favourite meal.</p>

        <?php if ($message !== ''): ?>
            <div class="message"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="field">
                <label>Full Name</label>
                <input type="text" name="name" required maxlength="100" placeholder="Enter your name">
            </div>
            <div class="field">
                <label>Email Address</label>
                <input type="email" name="email" required maxlength="190" placeholder="you@example.com">
            </div>
            <div class="field">
                <label>Password</label>
                <input type="password" name="password" required minlength="6" placeholder="Minimum 6 characters">
            </div>
            <button class="primary-btn" type="submit">Create Account</button>
        </form>

        <p class="auth-link">Already have an account? <a href="login.php">Login</a></p>
        <a class="back-home" href="index.php">← Back to Home</a>
    </div>
</main>
```

</div>
</body>
</html>
