<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$userId = (int) $_SESSION['user_id'];
$orderId = isset($_GET['id']) ? (int) $_GET['id'] : 0;

function h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function statusClass($status) {
    $classes = [
        'Pending' => 'pending',
        'Confirmed' => 'confirmed',
        'Preparing' => 'preparing',
        'Out for Delivery' => 'delivery',
        'Delivered' => 'delivered',
        'Cancelled' => 'cancelled'
    ];
    return $classes[$status] ?? 'pending';
}

$orders = [];
$selectedOrder = null;
$items = [];

if ($orderId > 0) {
    // Sirf logged-in customer ka order fetch hoga
    $stmt = $conn->prepare(
        "SELECT id, customer_name, address, payment_method,
                total_amount, status, created_at
         FROM orders
         WHERE id = ? AND user_id = ?
         LIMIT 1"
    );
    $stmt->bind_param("ii", $orderId, $userId);
    $stmt->execute();
    $selectedOrder = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if ($selectedOrder) {
        $stmt = $conn->prepare(
            "SELECT food_name, quantity, subtotal
             FROM order_items
             WHERE order_id = ?
             ORDER BY id ASC"
        );
        $stmt->bind_param("i", $orderId);
        $stmt->execute();
        $result = $stmt->get_result();

        while ($row = $result->fetch_assoc()) {
            $items[] = $row;
        }
        $stmt->close();
    }
} else {
    $stmt = $conn->prepare(
        "SELECT id, payment_method, total_amount, status, created_at
         FROM orders
         WHERE user_id = ?
         ORDER BY created_at DESC, id DESC"
    );
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $orders[] = $row;
    }
    $stmt->close();
}

$steps = ['Pending', 'Confirmed', 'Preparing', 'Out for Delivery', 'Delivered'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>My Orders | FoodFusion</title>

<style>
@import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700&display=swap');

*{box-sizing:border-box;margin:0;padding:0}
body{font-family:'DM Sans',Arial,sans-serif;background:#fffaf5;color:#30221c;line-height:1.6}
a{text-decoration:none;color:inherit}
.container{width:min(950px,92%);margin:auto}
header{background:#fff;border-bottom:1px solid #f0e6dc;padding:18px 0}
.nav{display:flex;align-items:center;justify-content:space-between;gap:15px}
.brand{font-size:26px;font-weight:800}
.brand span{color:#e96f32}
.back{border:1px solid #f0e6dc;border-radius:25px;padding:9px 14px;font-size:12px;font-weight:700}
main{padding:40px 0 70px}
h1{font:700 clamp(30px,5vw,42px) 'Playfair Display',Georgia,serif}
.subtitle{color:#83756c;font-size:14px;margin:8px 0 25px}
.card{background:white;border:1px solid #f0e6dc;border-radius:17px;padding:22px;margin:15px 0;box-shadow:0 7px 24px #42281908}
.top,.bottom{display:flex;justify-content:space-between;align-items:center;gap:15px;flex-wrap:wrap}
.order-no{font-weight:800;font-size:16px}
.muted{color:#83756c;font-size:12px}
.status{display:inline-block;border-radius:25px;padding:6px 11px;font-size:11px;font-weight:800;background:#fff0e5;color:#a84b18}
.confirmed{background:#eaf3ff;color:#285b9a}
.preparing{background:#fff2ce;color:#866000}
.delivery{background:#e9e5ff;color:#5142a0}
.delivered{background:#e5f5e8;color:#26743b}
.cancelled{background:#ffe8e8;color:#a52e2e}
.bottom{margin-top:17px;padding-top:15px;border-top:1px solid #f0e6dc}
.total{font-size:19px;font-weight:800}
.btn{display:inline-block;background:#e96f32;color:white;border-radius:9px;padding:11px 16px;font-size:12px;font-weight:800}
.btn:hover{background:#ce5820}
.items{margin-top:22px}
.item{display:flex;justify-content:space-between;gap:12px;padding:12px 0;border-bottom:1px solid #f0e6dc;font-size:13px}
.item:last-child{border-bottom:0}
.info-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px;margin-top:20px}
.info{background:#fff9f3;border-radius:10px;padding:13px;overflow-wrap:anywhere}
.info strong{display:block;font-size:11px;color:#83756c;margin-bottom:4px}
.info span{font-size:13px}
.tracking{display:grid;grid-template-columns:repeat(5,minmax(0,1fr));gap:6px;margin:28px 0 10px}
.step{text-align:center;position:relative;font-size:11px;color:#a79a91}
.dot{width:29px;height:29px;border-radius:50%;border:2px solid #e7dcd3;background:#fff;display:grid;place-items:center;margin:0 auto 8px;font-weight:800}
.step.done{color:#26743b;font-weight:700}
.step.done .dot{background:#e5f5e8;border-color:#6ab47a}
.step.current{color:#e96f32;font-weight:800}
.step.current .dot{background:#e96f32;border-color:#e96f32;color:white}
.step:not(:last-child):after{content:"";position:absolute;height:2px;background:#e7dcd3;top:14px;left:calc(50% + 17px);width:calc(100% - 25px)}
.step.done:not(:last-child):after{background:#6ab47a}
.notice{padding:15px;background:#ffe8e8;color:#a52e2e;border-radius:10px;margin-top:20px}
.empty{padding:25px;background:white;border:1px solid #f0e6dc;border-radius:15px;color:#83756c}
.back-link{display:inline-block;color:#e96f32;font-size:13px;font-weight:800;margin-bottom:18px}
footer{text-align:center;padding:20px;color:#83756c;font-size:11px;border-top:1px solid #f0e6dc}
@media(max-width:600px){
 main{padding-top:28px}
 .card{padding:16px}
 .info-grid{grid-template-columns:1fr}
 .step{font-size:9px}
 .dot{width:25px;height:25px}
 .step:not(:last-child):after{top:12px;left:calc(50% + 14px);width:calc(100% - 19px)}
}
</style>
</head>

<body>
<header>
    <div class="container nav">
        <a href="index.php" class="brand">Food<span>Fusion.</span></a>
        <a href="index.php" class="back">← Back to Home</a>
    </div>
</header>

<main class="container">

<?php if ($orderId > 0): ?>

    <a href="my_orders.php" class="back-link">← All My Orders</a>

    <?php if (!$selectedOrder): ?>

        <h1>Order Not Found</h1>
        <p class="subtitle">This order was not found in your account.</p>

    <?php else: ?>

        <?php
        $status = $selectedOrder['status'] ?: 'Pending';
        $statusIndex = array_search($status, $steps, true);
        ?>

        <h1>Track Your Order</h1>
        <p class="subtitle">
            Order #<?= (int)$selectedOrder['id'] ?> ·
            <?= h($selectedOrder['created_at']) ?>
        </p>

        <section class="card">
            <div class="top">
                <div>
                    <div class="order-no">Order #<?= (int)$selectedOrder['id'] ?></div>
                    <div class="muted">Current order status</div>
                </div>
                <span class="status <?= h(statusClass($status)) ?>">
                    <?= h($status) ?>
                </span>
            </div>

            <?php if ($status === 'Cancelled'): ?>

                <div class="notice">This order has been cancelled.</div>

            <?php else: ?>

                <div class="tracking">
                    <?php foreach ($steps as $i => $stepName): ?>
                        <div class="step <?= ($statusIndex !== false && $i < $statusIndex) ? 'done' : (($statusIndex === $i) ? 'current' : '') ?>">
                            <div class="dot">
                                <?= ($statusIndex !== false && $i < $statusIndex) ? '✓' : ($i + 1) ?>
                            </div>
                            <?= h($stepName) ?>
                        </div>
                    <?php endforeach; ?>
                </div>

                <p class="muted">
                    Order progress changes when the admin updates the order status.
                </p>

            <?php endif; ?>

            <div class="items">
                <h3 style="font-size:15px;margin-bottom:6px">Items in this order</h3>

                <?php if ($items): ?>
                    <?php foreach ($items as $item): ?>
                        <div class="item">
                            <span>
                                <?= h($item['food_name']) ?> × <?= (int)$item['quantity'] ?>
                            </span>
                            <strong>₹<?= number_format((float)$item['subtotal'], 2) ?></strong>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="muted">No item details found.</p>
                <?php endif; ?>
            </div>

            <div class="info-grid">
                <div class="info">
                    <strong>PAYMENT METHOD</strong>
                    <span><?= h($selectedOrder['payment_method']) ?></span>
                </div>
                <div class="info">
                    <strong>ORDER TOTAL</strong>
                    <span>₹<?= number_format((float)$selectedOrder['total_amount'], 2) ?></span>
                </div>
                <div class="info">
                    <strong>DELIVERY NAME</strong>
                    <span><?= h($selectedOrder['customer_name']) ?></span>
                </div>
                <div class="info">
                    <strong>DELIVERY ADDRESS</strong>
                    <span><?= h($selectedOrder['address']) ?></span>
                </div>
            </div>
        </section>

    <?php endif; ?>

<?php else: ?>

    <h1>My Orders</h1>
    <p class="subtitle">View your orders and track their progress.</p>

    <?php if ($orders): ?>

        <?php foreach ($orders as $order): ?>
            <?php $status = $order['status'] ?: 'Pending'; ?>

            <section class="card">
                <div class="top">
                    <div>
                        <div class="order-no">Order #<?= (int)$order['id'] ?></div>
                        <div class="muted">Placed on <?= h($order['created_at']) ?></div>
                    </div>

                    <span class="status <?= h(statusClass($status)) ?>">
                        <?= h($status) ?>
                    </span>
                </div>

                <div class="bottom">
                    <div>
                        <div class="muted">Payment: <?= h($order['payment_method']) ?></div>
                        <div class="total">₹<?= number_format((float)$order['total_amount'], 2) ?></div>
                    </div>

                    <a class="btn" href="my_orders.php?id=<?= (int)$order['id'] ?>">
                        Track Order →
                    </a>
                </div>
            </section>

        <?php endforeach; ?>

    <?php else: ?>

        <div class="empty">
            You haven't placed any orders using this account yet.
            <br><br>
            <a class="btn" href="index.php#menu">Explore Food</a>
        </div>

    <?php endif; ?>

<?php endif; ?>

</main>

<footer>© 2026 FoodFusion. Made with ♥ for food lovers.</footer>
</body>
</html>