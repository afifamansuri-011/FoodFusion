
<?php
session_start();

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit;
}

require_once __DIR__ . '/../db.php';

$message = '';
$customers = [];
$totalCustomers = 0;

$countResult = $conn->query(
    "SELECT COUNT(*) AS total FROM users WHERE role = 'customer'"
);

if ($countResult) {
    $countRow = $countResult->fetch_assoc();
    $totalCustomers = (int) $countRow['total'];
}

$result = $conn->query(
    "SELECT id, name, email, role
     FROM users
     WHERE role = 'customer'
     ORDER BY id DESC"
);

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $customers[] = $row;
    }
} else {
    $message = "Unable to load customer records.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manage Customers | FoodFusion</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 30px;
            font-family: Arial, sans-serif;
            background: #f5f6fa;
            color: #252525;
        }

        .container {
            max-width: 1100px;
            margin: auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 25px;
        }

        h1 {
            margin: 0 0 8px;
        }

        .subtitle {
            color: #666;
            margin: 0;
        }

        .back-btn {
            display: inline-block;
            background: #333;
            color: white;
            padding: 11px 17px;
            border-radius: 7px;
            text-decoration: none;
        }

        .stats {
            background: white;
            padding: 22px;
            border-radius: 12px;
            margin-bottom: 25px;
            box-shadow: 0 3px 12px #00000008;
        }

        .stats p {
            color: #666;
            margin: 0 0 8px;
        }

        .stats h2 {
            margin: 0;
            font-size: 32px;
        }

        .table-card {
            background: white;
            padding: 22px;
            border-radius: 12px;
            box-shadow: 0 3px 12px #00000008;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th, td {
            padding: 14px;
            border-bottom: 1px solid #eee;
            text-align: left;
        }

        th {
            background: #f8f8f8;
        }

        .role {
            display: inline-block;
            background: #e7f7ed;
            color: #187343;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 13px;
        }

        .message, .empty {
            padding: 15px;
            background: #fff5e8;
            border-radius: 8px;
            color: #754c16;
            margin-top: 15px;
        }

        @media (max-width: 600px) {
            body {
                padding: 15px;
            }

            .table-card {
                padding: 12px;
            }
        }
    </style>
</head>

<body>
<div class="container">

    <div class="header">
        <div>
            <h1>Manage Customers</h1>
            <p class="subtitle">
                View registered customers in FoodFusion.
            </p>
        </div>

        <a class="back-btn" href="dashboard.php">
            Back to Dashboard
        </a>
    </div>

    <div class="stats">
        <p>Total Registered Customers</p>
        <h2><?= $totalCustomers ?></h2>
    </div>

    <div class="table-card">
        <h2>Customer Directory</h2>

        <?php if ($message !== ''): ?>
            <div class="message">
                <?= htmlspecialchars($message) ?>
            </div>
        <?php elseif (count($customers) > 0): ?>

            <table>
                <thead>
                    <tr>
                        <th>Customer ID</th>
                        <th>Full Name</th>
                        <th>Email Address</th>
                        <th>Account Type</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($customers as $customer): ?>
                        <tr>
                            <td>
                                <?= htmlspecialchars((string) $customer['id']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($customer['name']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($customer['email']) ?>
                            </td>

                            <td>
                                <span class="role">
                                    <?= htmlspecialchars($customer['role']) ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

        <?php else: ?>

            <div class="empty">
                No registered customers found. Create a customer account
                through the registration page to see it listed here.
            </div>

        <?php endif; ?>
    </div>

</div>
</body>
</html>

