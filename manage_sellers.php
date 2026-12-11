
<?php
session_start();

if (
    !isset($_SESSION["admin_logged_in"]) ||
    $_SESSION["admin_logged_in"] !== true
) {
    header("Location: login.php");
    exit;
}

require_once "../db.php";

$message = "";
$messageType = "success";

// Approve / Reject seller
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $sellerId = filter_input(INPUT_POST, "seller_id", FILTER_VALIDATE_INT);
    $newStatus = $_POST["new_status"] ?? "";

    if (!$sellerId || !in_array($newStatus, ["approved", "rejected"], true)) {
        $message = "Invalid seller request.";
        $messageType = "error";
    } else {
        $stmt = $conn->prepare(
            "UPDATE sellers SET status = ? WHERE id = ?"
        );

        if ($stmt) {
            $stmt->bind_param("si", $newStatus, $sellerId);

            if ($stmt->execute()) {
                if ($stmt->affected_rows > 0) {
                    $message = $newStatus === "approved"
                        ? "Seller approved successfully!"
                        : "Seller rejected successfully!";
                } else {
                    // Check whether the seller exists and already has this status.
                    $check = $conn->prepare(
                        "SELECT id FROM sellers WHERE id = ?"
                    );
                    $check->bind_param("i", $sellerId);
                    $check->execute();
                    $exists = $check->get_result()->num_rows > 0;
                    $check->close();

                    $message = $exists
                        ? "Seller status is already " . $newStatus . "."
                        : "Seller not found.";

                    $messageType = $exists ? "success" : "error";
                }
            } else {
                $message = "Could not update seller status.";
                $messageType = "error";
            }

            $stmt->close();
        } else {
            $message = "Database query could not be prepared.";
            $messageType = "error";
        }
    }
}

// Fetch all sellers
$sellers = $conn->query(
    "SELECT id, name, email, phone, kitchen_name, address,
            status, created_at
     FROM sellers
     ORDER BY created_at DESC"
);

if (!$sellers) {
    die("Could not load sellers. Please check the sellers table.");
}

function h($value) {
    return htmlspecialchars((string)($value ?? ""), ENT_QUOTES, "UTF-8");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Sellers | FoodFusion Admin</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #fff7f0;
            color: #30221c;
        }

        .sidebar {
            width: 245px;
            min-height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: #30221c;
            padding: 28px 18px;
            color: white;
        }

        .brand {
            color: #ff9a61;
            font-size: 25px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .admin-label {
            color: #d7c7bd;
            font-size: 13px;
            margin-bottom: 35px;
        }

        .nav-link {
            display: block;
            padding: 14px;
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
            margin-left: 245px;
            padding: 30px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 25px;
        }

        h1 {
            margin: 0 0 8px;
            font-size: 28px;
        }

        .subtitle {
            margin: 0;
            color: #82746c;
        }

        .logout {
            background: #e96b2c;
            color: white;
            text-decoration: none;
            padding: 12px 20px;
            border-radius: 8px;
            font-weight: bold;
        }

        .message {
            padding: 14px 18px;
            border-radius: 9px;
            margin-bottom: 20px;
            background: #e8f7e9;
            color: #236b2c;
        }

        .message.error {
            background: #ffebeb;
            color: #a32626;
        }

        .summary {
            background: white;
            padding: 20px;
            border-radius: 12px;
            margin-bottom: 22px;
            box-shadow: 0 5px 20px rgba(48, 34, 28, 0.05);
        }

        .table-wrap {
            background: white;
            border-radius: 14px;
            padding: 18px;
            overflow-x: auto;
            box-shadow: 0 5px 20px rgba(48, 34, 28, 0.05);
        }

        table {
            width: 100%;
            min-width: 1000px;
            border-collapse: collapse;
        }

        th, td {
            padding: 15px 12px;
            border-bottom: 1px solid #f0e5dd;
            text-align: left;
            vertical-align: top;
            font-size: 14px;
        }

        th {
            background: #fff7f0;
            color: #5b4032;
        }

        .status {
            display: inline-block;
            padding: 7px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            text-transform: capitalize;
        }

        .pending {
            background: #fff0c2;
            color: #805b00;
        }

        .approved {
            background: #dff5e2;
            color: #216b31;
        }

        .rejected {
            background: #ffe1e1;
            color: #a32626;
        }

        .actions {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .action-btn {
            border: 0;
            border-radius: 7px;
            padding: 9px 11px;
            color: white;
            font-weight: bold;
            cursor: pointer;
        }

        .approve {
            background: #278443;
        }

        .reject {
            background: #c83d32;
        }

        .current {
            color: #82746c;
            font-size: 13px;
        }

        .empty {
            padding: 35px;
            text-align: center;
            color: #82746c;
        }

        @media (max-width: 700px) {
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
    <div class="admin-label">ADMIN PANEL</div>

    <a class="nav-link" href="dashboard.php">🏠 Dashboard</a>
    <a class="nav-link" href="manage_food.php">🍔 Manage Food</a>
    <a class="nav-link" href="manage_orders.php">📦 Manage Orders</a>
    <a class="nav-link" href="manage_customers.php">👥 Customers</a>
    <a class="nav-link active" href="manage_sellers.php">🏠 Manage Sellers</a>
    <a class="nav-link" href="../index.php">🌐 View Website</a>
</aside>

<main class="main">

    <div class="topbar">
        <div>
            <h1>Manage Sellers</h1>
            <p class="subtitle">
                View seller details and approve or reject kitchen registrations.
            </p>
        </div>

        <a class="logout" href="logout.php">Logout</a>
    </div>

    <?php if ($message !== ""): ?>
        <div class="message <?= $messageType === "error" ? "error" : "" ?>">
            <?= h($message) ?>
        </div>
    <?php endif; ?>

    <div class="summary">
        <strong>Total Registered Sellers:</strong>
        <?= $sellers->num_rows ?>
    </div>

    <div class="table-wrap">
        <?php if ($sellers->num_rows > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Seller Details</th>
                        <th>Kitchen Name</th>
                        <th>Address</th>
                        <th>Registration Date</th>
                        <th>Status</th>
                        <th>Admin Action</th>
                    </tr>
                </thead>

                <tbody>
                <?php while ($seller = $sellers->fetch_assoc()): ?>
                    <?php
                        $status = in_array(
                            $seller["status"],
                            ["pending", "approved", "rejected"],
                            true
                        ) ? $seller["status"] : "pending";
                    ?>

                    <tr>
                        <td><?= (int)$seller["id"] ?></td>

                        <td>
                            <strong><?= h($seller["name"]) ?></strong><br><br>
                            ✉️ <?= h($seller["email"]) ?><br><br>
                            📞 <?= h($seller["phone"] ?: "Not provided") ?>
                        </td>

                        <td><?= h($seller["kitchen_name"]) ?></td>

                        <td><?= nl2br(h($seller["address"] ?: "Not provided")) ?></td>

                        <td><?= h($seller["created_at"]) ?></td>

                        <td>
                            <span class="status <?= h($status) ?>">
                                <?= h(ucfirst($status)) ?>
                            </span>
                        </td>

                        <td>
                            <?php if ($status === "pending"): ?>
                                <div class="actions">
                                    <form method="POST"
                                          onsubmit="return confirm('Approve this seller?');">
                                        <input type="hidden" name="seller_id"
                                               value="<?= (int)$seller["id"] ?>">
                                        <input type="hidden" name="new_status"
                                               value="approved">
                                        <button class="action-btn approve" type="submit">
                                            ✓ Approve
                                        </button>
                                    </form>

                                    <form method="POST"
                                          onsubmit="return confirm('Reject this seller?');">
                                        <input type="hidden" name="seller_id"
                                               value="<?= (int)$seller["id"] ?>">
                                        <input type="hidden" name="new_status"
                                               value="rejected">
                                        <button class="action-btn reject" type="submit">
                                            ✕ Reject
                                        </button>
                                    </form>
                                </div>
                            <?php else: ?>
                                <span class="current">
                                    <?= $status === "approved"
                                        ? "Seller approved"
                                        : "Seller rejected" ?>
                                </span>

                                <div class="actions" style="margin-top:10px;">
                                    <?php if ($status === "approved"): ?>
                                        <form method="POST"
                                              onsubmit="return confirm('Reject this seller?');">
                                            <input type="hidden" name="seller_id"
                                                   value="<?= (int)$seller["id"] ?>">
                                            <input type="hidden" name="new_status"
                                                   value="rejected">
                                            <button class="action-btn reject" type="submit">
                                                Reject
                                            </button>
                                        </form>
                                    <?php else: ?>
                                        <form method="POST"
                                              onsubmit="return confirm('Approve this seller?');">
                                            <input type="hidden" name="seller_id"
                                                   value="<?= (int)$seller["id"] ?>">
                                            <input type="hidden" name="new_status"
                                                   value="approved">
                                            <button class="action-btn approve" type="submit">
                                                Approve
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="empty">
                <h3>No sellers registered yet</h3>
                <p>Seller registrations will appear here.</p>
            </div>
        <?php endif; ?>
    </div>

</main>
</body>
</html>
