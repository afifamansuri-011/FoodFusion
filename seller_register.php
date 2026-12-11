
<?php
session_start();
require_once 'db.php';

$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';
    $phone = trim($_POST['phone'] ?? '');
    $kitchen_name = trim($_POST['kitchen_name'] ?? '');
    $address = trim($_POST['address'] ?? '');

    if (
        $name === '' || $email === '' || $password === '' ||
        $phone === '' || $kitchen_name === '' || $address === ''
    ) {
        $message = 'Please fill in all fields.';
        $messageType = 'error';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = 'Please enter a valid email address.';
        $messageType = 'error';
    } elseif (strlen($password) < 6) {
        $message = 'Password must be at least 6 characters.';
        $messageType = 'error';
    } else {
        $check = $conn->prepare("SELECT id FROM sellers WHERE email = ?");
        $check->bind_param("s", $email);
        $check->execute();
        $result = $check->get_result();

        if ($result->num_rows > 0) {
            $message = 'This email is already registered.';
            $messageType = 'error';
        } else {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $conn->prepare(
                "INSERT INTO sellers
                (name, email, password, phone, kitchen_name, address)
                VALUES (?, ?, ?, ?, ?, ?)"
            );

            $stmt->bind_param(
                "ssssss",
                $name,
                $email,
                $hashedPassword,
                $phone,
                $kitchen_name,
                $address
            );

            if ($stmt->execute()) {
                $message = 'Registration successful! You can now log in.';
                $messageType = 'success';
            } else {
                $message = 'Registration failed. Please try again.';
                $messageType = 'error';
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
<title>Seller Registration | FoodFusion</title>
<style>
*{box-sizing:border-box}
body{
    margin:0;
    font-family:Arial,sans-serif;
    background:#fff8ef;
    color:#333;
    min-height:100vh;
    display:flex;
    align-items:center;
    justify-content:center;
    padding:25px;
}
.card{
    width:100%;
    max-width:520px;
    background:white;
    padding:30px;
    border-radius:18px;
    box-shadow:0 10px 35px rgba(0,0,0,.08);
}
h1{color:#d96b27;margin:0 0 8px}
.subtitle{color:#777;margin:0 0 22px;line-height:1.5}
label{display:block;font-weight:bold;margin:14px 0 6px}
input,textarea{
    width:100%;
    padding:12px;
    border:1px solid #ddd;
    border-radius:9px;
    font-size:15px;
}
textarea{resize:vertical;min-height:75px}
button{
    width:100%;
    margin-top:22px;
    border:0;
    border-radius:9px;
    padding:14px;
    background:#e87932;
    color:white;
    font-size:16px;
    font-weight:bold;
    cursor:pointer;
}
button:hover{background:#cb5e1e}
.message{padding:12px;border-radius:8px;margin:15px 0}
.success{background:#e8f7e9;color:#20652a}
.error{background:#ffeded;color:#a12222}
a{color:#d96b27}
.footer{text-align:center;margin-top:20px;color:#777;font-size:14px}
</style>
</head>
<body>
<div class="card">
    <h1>🍲 Join FoodFusion</h1>
    <p class="subtitle">
        Register your home kitchen and start listing your homemade food.
    </p>

    <?php if ($message !== ''): ?>
        <div class="message <?= htmlspecialchars($messageType) ?>">
            <?= htmlspecialchars($message) ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="">
        <label for="name">Your Full Name</label>
        <input id="name" type="text" name="name" required
               value="<?= htmlspecialchars($_POST['name'] ?? '') ?>">

        <label for="email">Email Address</label>
        <input id="email" type="email" name="email" required
               value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">

        <label for="password">Password</label>
        <input id="password" type="password" name="password"
               minlength="6" required>

        <label for="phone">Phone Number</label>
        <input id="phone" type="tel" name="phone" required
               value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>">

        <label for="kitchen_name">Kitchen Name</label>
        <input id="kitchen_name" type="text" name="kitchen_name" required
               placeholder="e.g. Afifa's Home Kitchen"
               value="<?= htmlspecialchars($_POST['kitchen_name'] ?? '') ?>">

        <label for="address">Kitchen Address</label>
        <textarea id="address" name="address" required><?= htmlspecialchars($_POST['address'] ?? '') ?></textarea>

        <button type="submit">Register My Kitchen</button>
    </form>

    <div class="footer">
        Already registered? <a href="seller_login.php">Seller Login</a>
        <br><br>
        <a href="index.php">← Back to FoodFusion</a>
    </div>
</div>
</body>
</html>
