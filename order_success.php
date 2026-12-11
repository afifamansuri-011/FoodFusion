<?php
session_start();

if (empty($_SESSION['checkout_details'])) {
    header("Location: index.php");
    exit;
}

$order = $_SESSION['checkout_details'];

// Cart clear karo, checkout details invoice ke liye rakho.
unset($_SESSION['cart']);

$name = $order['name'];
$phone = $order['phone'];
$orderId = (int)$order['order_id'];
$total = (float)$order['total'];

// India country code ke saath WhatsApp number.
$whatsappNumber = "91" . preg_replace('/\D/', '', $phone);

$message = "Hello " . $name . "! Thank you for ordering from FoodFusion. "
         . "Your order #" . $orderId . " has been confirmed. "
         . "Total amount: Rs. " . number_format($total, 2) . ". "
         . "Payment method: " . $order['payment'] . ". "
         . "Thank you!";

$whatsappLink = "https://wa.me/" . $whatsappNumber . "?text=" . urlencode($message);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Order Confirmed | FoodFusion</title>

<style>
* {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
}

body {
    font-family: Arial, sans-serif;
    background: #fffaf4;
    color: #33251e;
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
}

.card {
    background: white;
    width: 100%;
    max-width: 550px;
    padding: 40px 28px;
    border-radius: 20px;
    text-align: center;
    border: 1px solid #f0e5db;
    box-shadow: 0 8px 30px #00000008;
}

.check {
    width: 75px;
    height: 75px;
    line-height: 75px;
    margin: 0 auto 22px;
    border-radius: 50%;
    background: #e4f6e9;
    color: #218443;
    font-size: 40px;
}

h1 { margin-bottom: 12px; }

.message {
    color: #777;
    line-height: 1.6;
    margin-bottom: 25px;
}

.details {
    background: #fffaf4;
    border-radius: 12px;
    padding: 20px;
    text-align: left;
    margin-bottom: 25px;
}

.details p {
    margin: 12px 0;
    overflow-wrap: anywhere;
}

strong { color: #33251e; }

.amount {
    color: #d96b32;
    font-size: 21px;
    font-weight: bold;
}

.actions {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.btn {
    display: block;
    background: #e87536;
    color: white;
    text-decoration: none;
    padding: 14px 24px;
    border-radius: 10px;
    font-weight: bold;
}

.btn:hover { background: #c95c25; }

.whatsapp { background: #218c50; }
.whatsapp:hover { background: #176d3d; }

.note {
    font-size: 12px;
    color: #888;
    margin-top: 18px;
}
</style>
</head>

<body>
<div class="card">

    <div class="check">&#10003;</div>

    <h1>Order Confirmed!</h1>

    <p class="message">
        Thank you for choosing FoodFusion!
        Your order details have been received.
    </p>

    <div class="details">
        <p><strong>Order ID:</strong> #<?php echo $orderId; ?></p>

        <p><strong>Customer:</strong>
            <?php echo htmlspecialchars($name); ?>
        </p>

        <p><strong>Mobile:</strong>
            <?php echo htmlspecialchars($phone); ?>
        </p>

        <p><strong>Delivery Address:</strong>
            <?php echo nl2br(htmlspecialchars($order['address'])); ?>
        </p>

        <p><strong>Payment Method:</strong>
            <?php echo htmlspecialchars($order['payment']); ?>
        </p>

        <p><strong>Total Amount:</strong>
            <span class="amount">
                ₹<?php echo number_format($total, 2); ?>
            </span>
        </p>
    </div>

    <div class="actions">
        <a class="btn" href="invoice.php">Download / Print Invoice</a>

        <a class="btn whatsapp"
           href="<?php echo htmlspecialchars($whatsappLink); ?>"
           target="_blank" rel="noopener">
            Send Order Details on WhatsApp
        </a>

        <a class="btn" href="index.php">Continue Shopping</a>
    </div>

    <p class="note">
        WhatsApp message will open with pre-filled details. Click Send in WhatsApp.
        Invoice can be saved as PDF using the Print option.
    </p>

</div>
</body>
</html>