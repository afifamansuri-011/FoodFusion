<?php
session_start();
require_once 'db.php';

if (empty($_SESSION['checkout_details'])) {
    header("Location: index.php");
    exit;
}

$order = $_SESSION['checkout_details'];
$orderId = (int)$order['order_id'];

// Database se order verify karo.
$stmt = $conn->prepare(
    "SELECT * FROM orders WHERE id = ? AND phone = ?"
);
$stmt->bind_param("is", $orderId, $order['phone']);
$stmt->execute();

$orderResult = $stmt->get_result();
$dbOrder = $orderResult->fetch_assoc();
$stmt->close();

if (!$dbOrder) {
    exit("Invoice not found.");
}

// Order ke food items fetch karo.
$itemStmt = $conn->prepare(
    "SELECT food_name, price, quantity, subtotal
     FROM order_items
     WHERE order_id = ?"
);
$itemStmt->bind_param("i", $orderId);
$itemStmt->execute();

$itemsResult = $itemStmt->get_result();

$items = [];
$subtotal = 0;

while ($item = $itemsResult->fetch_assoc()) {
    $items[] = $item;
    $subtotal += (float)$item['subtotal'];
}

$itemStmt->close();

$delivery = (float)$dbOrder['total_amount'] - $subtotal;
$total = (float)$dbOrder['total_amount'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Invoice #<?php echo $orderId; ?> | FoodFusion</title>

<style>
* {
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background: #fffaf4;
    color: #33251e;
    padding: 30px 15px;
}

.invoice {
    max-width: 750px;
    margin: auto;
    background: white;
    padding: 35px;
    border: 1px solid #f0e5db;
    border-radius: 14px;
}

.header {
    display: flex;
    justify-content: space-between;
    gap: 20px;
    flex-wrap: wrap;
    border-bottom: 2px solid #e87536;
    padding-bottom: 20px;
}

.brand {
    color: #e87536;
    font-size: 30px;
    font-weight: bold;
}

h2 {
    margin: 25px 0 15px;
}

.details {
    margin-top: 22px;
    line-height: 1.9;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 25px;
}

th, td {
    padding: 13px 8px;
    border-bottom: 1px solid #eee2d8;
    text-align: left;
}

th {
    background: #fff4eb;
}

.right {
    text-align: right;
}

.total-section {
    max-width: 300px;
    margin: 20px 0 0 auto;
    line-height: 2;
}

.grand-total {
    border-top: 2px solid #e87536;
    padding-top: 8px;
    font-size: 20px;
    font-weight: bold;
    color: #d96b32;
}

.thanks {
    text-align: center;
    margin-top: 35px;
    color: #777;
}

.actions {
    text-align: center;
    margin: 25px auto;
}

button, .back {
    display: inline-block;
    border: none;
    background: #e87536;
    color: white;
    padding: 13px 22px;
    border-radius: 8px;
    font-size: 15px;
    text-decoration: none;
    cursor: pointer;
    margin: 5px;
}

.back {
    background: #66554a;
}

@media print {
    body {
        background: white;
        padding: 0;
    }

    .invoice {
        border: none;
        border-radius: 0;
        padding: 10px;
    }

    .actions {
        display: none;
    }
}
</style>
</head>

<body>

<div class="invoice">

    <div class="header">
        <div>
            <div class="brand">FoodFusion</div>
            <p>Homemade Food & Cloud Kitchen Platform</p>
        </div>

        <div>
            <h2>INVOICE</h2>
            <p><strong>Invoice No:</strong> FF-<?php echo $orderId; ?></p>
            <p><strong>Date:</strong>
                <?php echo date("d M Y", strtotime($dbOrder['created_at'])); ?>
            </p>
        </div>
    </div>

    <div class="details">
        <h3>Bill To:</h3>

        <p><strong>Name:</strong>
            <?php echo htmlspecialchars($dbOrder['customer_name']); ?>
        </p>

        <p><strong>Phone:</strong>
            <?php echo htmlspecialchars($dbOrder['phone']); ?>
        </p>

        <p><strong>Address:</strong>
            <?php echo nl2br(htmlspecialchars($dbOrder['address'])); ?>
        </p>

        <p><strong>Payment Method:</strong>
            <?php echo htmlspecialchars($dbOrder['payment_method']); ?>
        </p>

        <p><strong>Order ID:</strong> #<?php echo $orderId; ?></p>
    </div>

    <h2>Order Items</h2>

    <table>
        <thead>
            <tr>
                <th>Food Item</th>
                <th>Price</th>
                <th>Qty</th>
                <th class="right">Amount</th>
            </tr>
        </thead>

        <tbody>
        <?php foreach ($items as $item): ?>
            <tr>
                <td><?php echo htmlspecialchars($item['food_name']); ?></td>
                <td>₹<?php echo number_format((float)$item['price'], 2); ?></td>
                <td><?php echo (int)$item['quantity']; ?></td>
                <td class="right">
                    ₹<?php echo number_format((float)$item['subtotal'], 2); ?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

    <div class="total-section">
        <p>Subtotal:
            <strong>₹<?php echo number_format($subtotal, 2); ?></strong>
        </p>

        <p>Delivery Fee:
            <strong>₹<?php echo number_format($delivery, 2); ?></strong>
        </p>

        <p class="grand-total">Total:
            ₹<?php echo number_format($total, 2); ?>
        </p>
    </div>

    <div class="thanks">
        <h3>Thank You for Ordering!</h3>
        <p>We appreciate your support. Visit FoodFusion again!</p>
    </div>

</div>

<div class="actions">
    <button onclick="window.print()">Print / Save as PDF</button>
    <a class="back" href="index.php">Back to Home</a>
</div>

</body>
</html>