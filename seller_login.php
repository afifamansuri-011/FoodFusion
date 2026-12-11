
<?php
session_start();
require_once 'db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';

    $stmt = $conn->prepare(
        "SELECT id, name, email, password, kitchen_name, status
         FROM sellers WHERE email = ? LIMIT 1"
    );
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($seller = $result->fetch_assoc()) {
        if (password_verify($password, $seller['password'])) {
            if ($seller['status'] !== 'approved') {
                $error = 'Your seller account is pending approval.';
            } else {
                session_regenerate_id(true);
                $_SESSION['seller_id'] = $seller['id'];
                $_SESSION['seller_name'] = $seller['name'];
                $_SESSION['kitchen_name'] = $seller['kitchen_name'];

                header('Location: seller_dashboard.php');
                exit;
            }
        } else {
            $error = 'Incorrect email or password.';
        }
    } else {
        $error = 'Seller account not found. Please register first.';
    }

    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Seller Login | FoodFusion</title>
<style>
*{box-sizing:border-box}
body{margin:0;min-height:100vh;display:flex;align-items:center;
justify-content:center;padding:20px;background:#fff8ef;
font-family:Arial,sans-serif;color:#333}
.card{background:white;width:100%;max-width:430px;padding:30px;
border-radius:18px;box-shadow:0 10px 35px #00000012}
h1{color:#d96b27;margin-top:0}
p{color:#777;line-height:1.5}
label{display:block;font-weight:bold;margin:17px 0 7px}
input{width:100%;padding:12px;border:1px solid #ddd;
border-radius:9px;font-size:15px}
button{width:100%;padding:13px;margin-top:22px;border:0;
border-radius:9px;background:#e87932;color:white;font-size:16px;
font-weight:bold;cursor:pointer}
.error{background:#ffeded;color:#a12222;padding:12px;border-radius:8px}
a{color:#d96b27}
.footer{text-align:center;margin-top:20px;line-height:2}
</style>
</head>
<body>
<div class="card">
    <h1>🍲 Seller Login</h1>
    <p>Login to manage your home kitchen on FoodFusion.</p>

    <?php if ($error !== ''): ?>
        <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST">
        <label for="email">Email Address</label>
        <input id="email" type="email" name="email" required>

        <label for="password">Password</label>
        <input id="password" type="password" name="password" required>

        <button type="submit">Login to My Kitchen</button>
    </form>

    <div class="footer">
        New seller? <a href="seller_register.php">Register here</a><br>
        <a href="index.php">← Back to FoodFusion</a>
    </div>
</div>
</body>
</html>
