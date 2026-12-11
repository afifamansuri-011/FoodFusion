<?php
require_once __DIR__ . '/db.php';

$order = null;
$message = '';

$statuses = [
    'Pending' => 'Order Placed',
    'Confirmed' => 'Order Confirmed',
    'Preparing' => 'Preparing Your Food',
    'Out for Delivery' => 'Out for Delivery',
    'Delivered' => 'Delivered'
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $orderId = filter_input(INPUT_POST, 'order_id', FILTER_VALIDATE_INT);
    $phone = trim($_POST['phone'] ?? '');

    if (!$orderId || $phone === '') {
        $message = 'Please enter a valid Order ID and phone number.';
    } else {
        $stmt = $conn->prepare(
            "SELECT id, customer_name, phone, address,
                    payment_method, total_amount, status, created_at
             FROM orders
             WHERE id = ? AND phone = ?
             LIMIT 1"
        );

        $stmt->bind_param("is", $orderId, $phone);
        $stmt->execute();
        $result = $stmt->get_result();
        $order = $result->fetch_assoc();
        $stmt->close();

        if (!$order) {
            $message = 'No matching order was found. Please check your details.';
        }
    }
}

$currentStatus = $order['status'] ?? '';
$currentStep = array_search($currentStatus, array_keys($statuses), true);
$isCancelled = $currentStatus === 'Cancelled';
$isUnknown = $order && !isset($statuses[$currentStatus]);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Track Your Order | FoodFusion</title>

<style>
* { box-sizing: border-box; }
body {
    margin: 0;
    padding: 25px 15px;
    font-family: Arial, sans-serif;
    background: #fff8f5;
    color: #292929;
}
.container { max-width: 700px; margin: auto; }
.card {
    background: white;
    padding: 25px;
    margin-bottom: 20px;
    border-radius: 14px;
    box-shadow: 0 4px 20px #0000000b;
}
.logo {
    color: #e85d45;
    font-size: 24px;
    font-weight: bold;
    text-decoration: none;
}
h1 { margin-bottom: 8px; }
.subtitle { color: #777; }
label {
    display: block;
    margin: 16px 0 7px;
    font-weight: bold;
}
input {
    width: 100%;
    padding: 12px;
    border: 1px solid #ddd;
    border-radius: 7px;
}
button {
    width: 100%;
    padding: 13px;
    margin-top: 20px;
    background: #e85d45;
    color: white;
    border: none;
    border-radius: 7px;
    font-weight: bold;
    cursor: pointer;
}
.message {
    padding: 12px;
    border-radius: 7px;
    background: #fff0ed;
    color: #a12e20;
    margin-top: 15px;
}
.detail {
    padding: 12px 0;
    border-bottom: 1px solid #eee;
}
.timeline { margin-top: 24px; }
.step {
    position: relative;
    padding: 0 0 25px 38px;
    border-left: 2px solid #ddd;
    margin-left: 12px;
}
.step:last-child { border-left-color: transparent; }
.dot {
    position: absolute;
    left: -10px;
    top: 0;
    width: 18px;
    height: 18px;
    border-radius: 50%;
    background: #ddd;
}
.step.done { border-left-color: #26945c; }
.step.done .dot { background: #26945c; }
.step h3 { margin: 0 0 6px; font-size: 16px; }
.step p { margin: 0; color: #777; font-size: 14px; }
.status-message {
    padding: 14px;
    border-radius: 8px;
    background: #fff2e2;
    margin-top: 15px;
}
a { color: #e85d45; }
</style>
</head>

<body>
<div class="container">

    <p><a class="logo" href="index.php">FoodFusion.</a></p>

    <div class="card">
        <h1>Track Your Order</h1>
        <p class="subtitle">
            Enter your order details to check the latest status.
        </p>

        <form method="POST">
            <label for="order_id">Order ID</label>
            <input id="order_id" type="number" name="order_id"
                   min="1" required
                   value="<?= isset($_POST['order_id'])
                       ? htmlspecialchars((string)$_POST['order_id']) : '' ?>"
                   placeholder="Example: 1">

            <label for="phone">Phone Number</label>
            <input id="phone" type="tel" name="phone"
                   required maxlength="20"
                   value="<?= isset($_POST['phone'])
                       ? htmlspecialchars($_POST['phone']) : '' ?>"
                   placeholder="Enter the phone number used for your order">

            <button type="submit">Track Order</button>
        </form>

        <?php if ($message !== ''): ?>
            <div class="message">
                <?= htmlspecialchars($message) ?>
            </div>
        <?php endif; ?>
    </div>

    <?php if ($order): ?>
    <div class="card">
        <h2>Order #<?= (int)$order['id'] ?></h2>

        <div class="detail">
            <strong>Customer:</strong>
            <?= htmlspecialchars($order['customer_name']) ?>
        </div>

        <div class="detail">
            <strong>Total Amount:</strong>
            ₹<?= number_format((float)$order['total_amount'], 2) ?>
        </div>

        <div class="detail">
            <strong>Payment Method:</strong>
            <?= htmlspecialchars($order['payment_method']) ?>
        </div>

        <div class="detail">
            <strong>Order Date:</strong>
            <?= htmlspecialchars($order['created_at']) ?>
        </div>

        <?php if ($isCancelled): ?>
            <div class="status-message">
                <strong>Order Cancelled</strong>
                <p>This order has been cancelled.</p>
            </div>

        <?php elseif ($isUnknown): ?>
            <div class="status-message">
                Current status:
                <?= htmlspecialchars($currentStatus) ?>
            </div>

        <?php else: ?>
            <h2>Order Progress</h2>

            <div class="timeline">
                <?php $i = 0; ?>
                <?php foreach ($statuses as $key => $label): ?>
                    <div class="step <?= $i <= $currentStep ? 'done' : '' ?>">
                        <span class="dot"></span>
                        <h3><?= htmlspecialchars($label) ?></h3>
                        <p>
                            <?php if ($i < $currentStep): ?>
                                Completed
                            <?php elseif ($i === $currentStep): ?>
                                Current status
                            <?php else: ?>
                                Awaiting previous step
                            <?php endif; ?>
                        </p>
                    </div>
                    <?php $i++; ?>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
    <?php endif; ?>

    <p><a href="index.php">← Back to Home</a></p>
</div>
</body>
</html>