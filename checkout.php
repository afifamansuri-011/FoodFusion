
<?php
session_start();
require_once 'db.php';

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

if (empty($_SESSION['cart'])) {
    header("Location: cart.php");
    exit;
}

$cart = $_SESSION['cart'];
$subtotal = 0;

foreach ($cart as $item) {
    $subtotal += (float)$item['price'] * (int)$item['quantity'];
}

$delivery = 30;
$total = $subtotal + $delivery;
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST['name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $payment = $_POST['payment'] ?? '';

    if ($name === "" || $phone === "" || $address === "" || $payment === "") {
        $error = "Please fill in all details.";
    } elseif (!preg_match('/^[0-9]{10}$/', $phone)) {
        $error = "Please enter a valid 10-digit mobile number.";
    } elseif (!in_array($payment, ['COD', 'UPI', 'Card Demo'], true)) {
    $error = "Please select a valid payment method.";
    } else {
        $transactionStarted = false;

        try {
            // Start database transaction
            $conn->begin_transaction();
            $transactionStarted = true;

            
            
            // Save customer order and link it to the logged-in account
            $userId = isset($_SESSION['user_id'])
                ? (int) $_SESSION['user_id']
                : null;

            $stmt = $conn->prepare(
                "INSERT INTO orders
                (user_id, customer_name, phone, address, payment_method, total_amount)
                VALUES (?, ?, ?, ?, ?, ?)"
            );

            $stmt->bind_param(
                "issssd",
                $userId,
                $name,
                $phone,
                $address,
                $payment,
                $total
            );

            $stmt->execute();
            $orderId = $conn->insert_id;
            $stmt->close();


            // Save every food item belonging to this order
            $itemStmt = $conn->prepare(
                "INSERT INTO order_items
                (order_id, food_id, food_name, price, quantity, subtotal)
                VALUES (?, ?, ?, ?, ?, ?)"
            );

            foreach ($cart as $item) {
                $foodId = (int)$item['id'];
                $foodName = $item['name'];
                $price = (float)$item['price'];
                $quantity = (int)$item['quantity'];
                $lineTotal = $price * $quantity;

                $itemStmt->bind_param(
                    "iisdid",
                    $orderId,
                    $foodId,
                    $foodName,
                    $price,
                    $quantity,
                    $lineTotal
                );

                $itemStmt->execute();
            }

            $itemStmt->close();

            // Confirm that all database inserts succeeded
            $conn->commit();
            $transactionStarted = false;

            // Keep order details for confirmation page
            $_SESSION['checkout_details'] = [
                'order_id' => $orderId,
                'name' => $name,
                'phone' => $phone,
                'address' => $address,
                'payment' => $payment,
                'total' => $total
            ];

            header("Location: order_success.php");
            exit;

        } catch (Throwable $e) {
            if ($transactionStarted) {
                $conn->rollback();
            }

            error_log("FoodFusion order error: " . $e->getMessage());
            $error = "Your order could not be saved. Please check your database tables and try again.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Checkout | FoodFusion</title>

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
    padding: 30px 16px;
}

.container {
    max-width: 950px;
    margin: auto;
}

header {
    margin-bottom: 28px;
}

header a {
    color: #d96b32;
    text-decoration: none;
    font-weight: bold;
}

h1 {
    margin-top: 18px;
    margin-bottom: 8px;
}

.subtitle {
    color: #777;
    margin-bottom: 25px;
}

.layout {
    display: grid;
    grid-template-columns: 1.4fr 1fr;
    gap: 24px;
}

.card {
    background: white;
    border: 1px solid #f0e5db;
    border-radius: 16px;
    padding: 24px;
    box-shadow: 0 5px 20px #00000008;
}

h2 {
    font-size: 20px;
    margin-bottom: 20px;
}

label {
    display: block;
    margin: 15px 0 7px;
    font-weight: bold;
    font-size: 14px;
}

input, textarea, select {
    width: 100%;
    padding: 13px;
    border: 1px solid #e4d8ce;
    border-radius: 9px;
    font-size: 15px;
    background: #fffdfb;
}

textarea {
    min-height: 100px;
    resize: vertical;
}

button {
    width: 100%;
    border: none;
    border-radius: 10px;
    background: #e87536;
    color: white;
    padding: 15px;
    margin-top: 22px;
    font-size: 16px;
    font-weight: bold;
    cursor: pointer;
}

button:hover {
    background: #c95c25;
}

.summary-row {
    display: flex;
    justify-content: space-between;
    gap: 12px;
    margin: 16px 0;
    color: #62564e;
}

.total {
    border-top: 1px solid #eee2d8;
    padding-top: 18px;
    font-size: 19px;
    font-weight: bold;
    color: #33251e;
}

.error {
    background: #fff0ed;
    color: #b42318;
    padding: 12px;
    border-radius: 8px;
    margin-bottom: 15px;
}

@media (max-width: 650px) {
    .layout {
        grid-template-columns: 1fr;
    }
}
.upi-box {
    display: none;
    margin-top: 18px;
    padding: 20px;
    background: #fff7f0;
    border: 1px solid #f0e0d4;
    border-radius: 14px;
    text-align: center;
}

.upi-box img {
    display: block;
    width: 200px;
    max-width: 100%;
    height: auto;
    margin: 15px auto;
    padding: 8px;
    background: white;
    border-radius: 8px;
}

.upi-box p {
    color: #62564e;
    font-size: 14px;
    line-height: 1.6;
}

</style>
</head>

<body>
<div class="container">

<header>
    <a href="index.php">← Back to FoodFusion</a>
    <h1>Checkout</h1>
    <p class="subtitle">Enter your details to place your food order.</p>
</header>

<div class="layout">

    <section class="card">
        <h2>Delivery Details</h2>

        <?php if ($error !== ""): ?>
            <div class="error">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="checkout.php">

            <label for="name">Full Name</label>
            <input type="text" id="name" name="name"
                   value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>"
                   required>

            <label for="phone">Mobile Number</label>
            <input type="tel" id="phone" name="phone"
                   maxlength="10" pattern="[0-9]{10}"
                   value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>"
                   placeholder="10-digit mobile number" required>

            <label for="address">Full Delivery Address</label>
            <textarea id="address" name="address"
                      placeholder="House no., area, city, pincode"
                      required><?php echo htmlspecialchars($_POST['address'] ?? ''); ?></textarea>

            <label for="payment">Payment Method</label>
            <select id="payment" name="payment" required>
                <option value="">Select payment method</option>
                <option value="COD">Cash on Delivery</option>
                <option value="UPI">UPI (demo selection)</option>
				<option value="Card Demo">Credit / Debit Card (Demo)</option>
            </select>


<div class="upi-box" id="upiBox">
    <h3>Scan & Pay with UPI</h3>

    <img src="images/upi_qr.png"
         alt="UPI Payment QR Code">

    <p>Scan this QR code using your UPI app.</p>

    <h2>Pay ₹<?php echo number_format($total, 2); ?></h2>

    <p>Please complete your demo payment before placing your order.</p>
</div>

<div id="cardDemoBox" style="display:none; margin:15px 0;
     padding:20px; background:#fff8f2;
     border:1px solid #ead8ca; border-radius:12px;
     color:#352820;">

    <h3 style="color:#352820;">💳 Credit / Debit Card</h3>
    <p style="color:#74645a;">
        Demo only — no real payment will be processed.
    </p>

    <label style="display:block; margin-top:12px;">
        Cardholder Name
    </label>
    <input type="text" placeholder="Enter cardholder name"
           style="width:100%; padding:12px; color:#222;
           background:white; border:1px solid #ccc;">

    <label style="display:block; margin-top:12px;">
        Card Number
    </label>
    <input type="text" placeholder="Demo card number (not processed)"
           style="width:100%; padding:12px; color:#222;
           background:white; border:1px solid #ccc;">

    <div style="display:flex; gap:12px; margin-top:12px;">
        <div style="flex:1;">
            <label>Expiry Date</label>
            <input type="text" placeholder="MM/YY"
                   style="width:100%; padding:12px; color:#222;
                   background:white; border:1px solid #ccc;">
        </div>
        <div style="flex:1;">
            <label>CVV</label>
            <input type="password" placeholder="Demo only"
                   style="width:100%; padding:12px; color:#222;
                   background:white; border:1px solid #ccc;">
        </div>
    </div>

    <p style="font-size:13px; color:#74645a; margin-top:12px;">
        This is a college demonstration form. No card payment is made.
        Do not enter real card details.
    </p>
</div>

            <button type="submit">Place Order · ₹<?php echo number_format($total, 2); ?></button>
        </form>
    </section>

    <aside class="card">
        <h2>Order Summary</h2>

        <?php foreach ($cart as $item): ?>
            <div class="summary-row">
                <span>
                    <?php echo htmlspecialchars($item['name']); ?>
                    × <?php echo (int)$item['quantity']; ?>
                </span>
                <span>
                    ₹<?php echo number_format(
                        $item['price'] * $item['quantity'], 2
                    ); ?>
                </span>
            </div>
        <?php endforeach; ?>

        <div class="summary-row">
            <span>Subtotal</span>
            <span>₹<?php echo number_format($subtotal, 2); ?></span>
        </div>

        <div class="summary-row">
            <span>Delivery Fee</span>
            <span>₹<?php echo number_format($delivery, 2); ?></span>
        </div>

        <div class="summary-row total">
            <span>Total</span>
            <span>₹<?php echo number_format($total, 2); ?></span>
        </div>
    </aside>

</div>
</div>
<script>
const paymentSelect = document.getElementById('payment');
const upiBox = document.getElementById('upiBox');

function toggleUpiQr() {
    if (paymentSelect && upiBox) {
        upiBox.style.display =
            paymentSelect.value === 'UPI' ? 'block' : 'none';
    }
}

if (paymentSelect) {
    paymentSelect.addEventListener('change', toggleUpiQr);
    toggleUpiQr();
}
const cardDemoBox = document.getElementById('cardDemoBox');

function toggleCardDemo() {
    if (paymentSelect && cardDemoBox) {
        cardDemoBox.style.display =
            paymentSelect.value === 'Card Demo' ? 'block' : 'none';
    }
}

if (paymentSelect) {
    paymentSelect.addEventListener('change', toggleCardDemo);
    toggleCardDemo();
}
</script>
</body>


</html>