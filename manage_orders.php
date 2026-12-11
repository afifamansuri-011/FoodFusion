
<?php
session_start();

if (
    !isset($_SESSION['admin_logged_in']) ||
    $_SESSION['admin_logged_in'] !== true
) {
    header("Location: login.php");
    exit;
}

require_once __DIR__ . '/../db.php';

$allowedStatuses = [
    'Pending',
    'Confirmed',
    'Preparing',
    'Out for Delivery',
    'Delivered',
    'Cancelled'
];

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $orderId = filter_input(INPUT_POST, 'order_id', FILTER_VALIDATE_INT);
    $newStatus = $_POST['status'] ?? '';

    if (!$orderId || !in_array($newStatus, $allowedStatuses, true)) {
        $message = 'Invalid order or status.';
    } else {
        $stmt = $conn->prepare(
            "UPDATE orders SET status = ? WHERE id = ?"
        );

        if ($stmt) {
            $stmt->bind_param("si", $newStatus, $orderId);

            if ($stmt->execute()) {
                $message = $stmt->affected_rows > 0
                    ? 'Order status updated successfully.'
                    : 'No change was made. The order may already have this status.';
            } else {
                $message = 'Unable to update order status.';
            }

            $stmt->close();
        } else {
            $message = 'Unable to prepare the status update.';
        }
    }
}

$orders = [];
$result = $conn->query("SELECT * FROM orders ORDER BY id DESC");

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $orders[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Orders | FoodFusion</title>

<style>
* { box-sizing: border-box; }

body {
    margin: 0;
    background: #fff7f0;
    font-family: Arial, sans-serif;
    color: #30221c;
}

.sidebar {
    width: 230px;
    min-height: 100vh;
    position: fixed;
    top: 0;
    left: 0;
    padding: 28px 18px;
    background: #30221c;
    color: white;
}

.brand {
    font-size: 25px;
    font-weight: bold;
    color: #ff9a61;
    margin-bottom: 30px;
}

.nav-link {
    display: block;
    padding: 13px;
    margin: 8px 0;
    color: white;
    text-decoration: none;
    border-radius: 8px;
}

.nav-link:hover,
.nav-link.active {
    background: #e96b2c;
}

.main {
    margin-left: 230px;
    padding: 30px;
}

h1 { margin-top: 0; }
.subtitle { color: #82746c; }

.table-box {
    background: white;
    padding: 20px;
    border-radius: 14px;
    box-shadow: 0 5px 20px rgba(48,34,28,.06);
    overflow-x: auto;
    margin-top: 25px;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 850px;
}

th, td {
    padding: 14px;
    text-align: left;
    border-bottom: 1px solid #eee4dc;
    font-size: 14px;
}

th { background: #fff0e5; }

select {
    padding: 9px;
    border: 1px solid #e3d5ca;
    border-radius: 6px;
    margin-bottom: 7px;
    max-width: 155px;
}

.save {
    display: inline-block;
    padding: 10px 13px;
    border: none;
    border-radius: 6px;
    background: #e96b2c;
    color: white;
    cursor: pointer;
}

.message {
    background: #fff0e5;
    padding: 14px;
    border-radius: 10px;
    margin-bottom: 15px;
}

@media (max-width: 650px) {
    .sidebar {
        position: static;
        width: 100%;
        min-height: auto;
    }

    .main {
        margin-left: 0;
        padding: 18px;
    }
}
</style>
</head>

<body>

<aside class="sidebar">
    <div class="brand">FoodFusion</div>

    <a class="nav-link" href="dashboard.php">🏠 Dashboard</a>
    <a class="nav-link" href="manage_food.php">🍔 Manage Food</a>
    <a class="nav-link active" href="manage_orders.php">📦 Manage Orders</a>
    <a class="nav-link" href="manage_customers.php">👥 Customers</a>
    <a class="nav-link" href="../index.php">🌐 View Website</a>
    <a class="nav-link" href="logout.php">🚪 Logout</a>
</aside>

<main class="main">
    <h1>Manage Orders 📦</h1>
    <p class="subtitle">
        Review customer orders and update their delivery status.
    </p>

    <div class="table-box">

        <?php if ($message !== ''): ?>
            <div class="message">
                <?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <?php if (count($orders) > 0): ?>

        <table>
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Customer</th>
                    <th>Phone</th>
                    <th>Address</th>
                    <th>Payment</th>
                    <th>Total</th>
                    <th>Current Status</th>
                    <th>Update Status</th>
                </tr>
            </thead>

            <tbody>
            <?php foreach ($orders as $order): ?>
                <tr>
                    <td>
                        #<?= (int)$order['id'] ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($order['customer_name'], ENT_QUOTES, 'UTF-8') ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($order['phone'], ENT_QUOTES, 'UTF-8') ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($order['address'], ENT_QUOTES, 'UTF-8') ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($order['payment_method'], ENT_QUOTES, 'UTF-8') ?>
                    </td>

                    <td>
                        ₹<?= number_format((float)$order['total_amount'], 2) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($order['status'], ENT_QUOTES, 'UTF-8') ?>
                    </td>

                    <td>
                        <form method="POST" action="manage_orders.php">
                            <input
                                type="hidden"
                                name="order_id"
                                value="<?= (int)$order['id'] ?>"
                            >

                            <select name="status" required>
                                <?php foreach ($allowedStatuses as $status): ?>
                                    <option
                                        value="<?= htmlspecialchars($status, ENT_QUOTES, 'UTF-8') ?>"
                                        <?= $order['status'] === $status ? 'selected' : '' ?>
                                    >
                                        <?= htmlspecialchars($status, ENT_QUOTES, 'UTF-8') ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>

                            <br>

                            <button class="save" type="submit">
                                Save Status
                            </button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>

        <?php else: ?>
            <div class="message">
                No orders have been placed yet.
            </div>
        <?php endif; ?>

    </div>
</main>

</body>
</html>
