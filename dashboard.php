
<?php
session_start();

if (!isset($_SESSION["admin_logged_in"]) || $_SESSION["admin_logged_in"] !== true) {
    header("Location: login.php");
    exit;
}

require_once "../db.php";

$adminName = $_SESSION["admin_username"] ?? "admin";

// Database se total records count karne ka function
function getCount($conn, $sql) {
    $result = $conn->query($sql);

    if ($result && $row = $result->fetch_assoc()) {
        return (int) $row["total"];
    }

    return 0;
}

// Dashboard statistics
$totalFoods = getCount($conn, "SELECT COUNT(*) AS total FROM foods");
$totalOrders = getCount($conn, "SELECT COUNT(*) AS total FROM orders");
$pendingOrders = getCount(
    $conn,
    "SELECT COUNT(*) AS total FROM orders WHERE LOWER(status) = 'pending'"
);
$totalCustomers = getCount($conn, "SELECT COUNT(*) AS total FROM users");

$totalSellers = getCount($conn, "SELECT COUNT(*) AS total FROM sellers");

$approvedSellers = getCount($conn, "SELECT COUNT(*) AS total FROM sellers WHERE status = 'approved'");

$pendingSellers = getCount($conn, "SELECT COUNT(*) AS total FROM sellers WHERE status = 'pending'");

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FoodFusion Admin Dashboard</title>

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
            height: 100vh;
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
            margin-bottom: 30px;
        }

        h1 {
            margin: 0 0 8px;
            font-size: 28px;
        }

        .welcome {
            color: #82746c;
            margin: 0;
        }

        .logout {
            background: #e96b2c;
            color: white;
            text-decoration: none;
            padding: 12px 20px;
            border-radius: 8px;
            font-weight: bold;
        }

        
.stats {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 18px;
    margin-bottom: 28px;
}

.stat-card {
    background: white;
    padding: 22px;
    border-radius: 15px;
    box-shadow: 0 5px 20px rgba(48, 34, 28, 0.06);
    border-left: 4px solid #e96b2c;
}

.stat-card p {
    color: #82746c;
    margin: 0 0 10px;
    font-size: 14px;
}

.stat-card h2 {
    margin: 0;
    font-size: 30px;
    color: #30221c;
}

@media (max-width: 850px) {
    .stats {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 420px) {
    .stats {
        grid-template-columns: 1fr;
    }
}


        .card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(48, 34, 28, 0.06);
        }

        .card-icon {
            font-size: 30px;
            margin-bottom: 15px;
        }

        .card h3 {
            margin: 0 0 10px;
            font-size: 17px;
        }

        .card p {
            color: #82746c;
            font-size: 14px;
            line-height: 1.6;
        }

        .card-link {
            display: inline-block;
            margin-top: 8px;
            color: #e96b2c;
            text-decoration: none;
            font-weight: bold;
        }

        .section-title {
            margin: 32px 0 15px;
        }

        .notice {
            background: white;
            padding: 22px;
            border-radius: 12px;
            line-height: 1.8;
            color: #6d5c52;
        }

        @media (max-width: 850px) {
            .sidebar {
                width: 190px;
            }

            .main {
                margin-left: 190px;
                padding: 20px;
            }

            .cards {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 580px) {
            .sidebar {
                position: static;
                width: 100%;
                height: auto;
            }

            .admin-label {
                margin-bottom: 15px;
            }

            .main {
                margin-left: 0;
                padding: 18px;
            }

            .cards {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

    <aside class="sidebar">
        <div class="brand">FoodFusion</div>
        <div class="admin-label">ADMIN PANEL</div>

        <a class="nav-link active" href="dashboard.php">🏠 Dashboard</a>
        <a class="nav-link" href="manage_food.php">🍔 Manage Food</a>
        <a class="nav-link" href="manage_orders.php">📦 Manage Orders</a>
        <a class="nav-link" href="manage_customers.php">👥 Customers</a>
		<a class="nav-link" href="manage_sellers.php">🏠 Manage Sellers</a>
        <a class="nav-link" href="../index.php">🌐 View Website</a>
    </aside>

    <main class="main">

        <div class="topbar">
            <div>
                <h1>Dashboard</h1>
                <p class="welcome">
                    Welcome back, <?= htmlspecialchars($adminName, ENT_QUOTES, "UTF-8") ?>!
                    Manage your FoodFusion website here.
                </p>
            </div>

            <a class="logout" href="logout.php">Logout</a>
        </div>
        
<h2 class="section-title">Dashboard Statistics</h2>

<div class="stats">
    <div class="stat-card">
        <p>🍔 Total Food Items</p>
        <h2><?= $totalFoods ?></h2>
    </div>

    <div class="stat-card">
        <p>📦 Total Orders</p>
        <h2><?= $totalOrders ?></h2>
    </div>

    <div class="stat-card">
        <p>⏳ Pending Orders</p>
        <h2><?= $pendingOrders ?></h2>
    </div>

    <div class="stat-card">
        <p>👥 Total Customers</p>
        <h2><?= $totalCustomers ?></h2>
    </div>
</div>

<div class="stats">
    <div class="stat-card">
        <p>🏠 Total Sellers</p>
        <h2><?= $totalSellers ?></h2>
    </div>

    <div class="stat-card">
        <p>✅ Approved Sellers</p>
        <h2><?= $approvedSellers ?></h2>
    </div>

    <div class="stat-card">
        <p>⏳ Pending Sellers</p>
        <h2><?= $pendingSellers ?></h2>
    </div>
</div>


        <div class="cards">

            <div class="card">
                <div class="card-icon">🍔</div>
                <h3>Manage Food</h3>
                <p>Add new food items, update prices and manage your menu.</p>
                <a class="card-link" href="manage_food.php">Manage Menu →</a>
            </div>

            <div class="card">
                <div class="card-icon">📦</div>
                <h3>Manage Orders</h3>
                <p>View customer orders and update their order status.</p>
                <a class="card-link" href="manage_orders.php">View Orders →</a>
            </div>

            <div class="card">
                <div class="card-icon">👥</div>
                <h3>Customers</h3>
                <p>View customer information and their order details.</p>
                <a class="card-link" href="manage_customers.php">View Customers →</a>
            </div>

        </div>

        <h2 class="section-title">Quick Overview</h2>

        
<div class="notice">
    <strong>FoodFusion Admin Dashboard</strong><br>
    Your dashboard is connected to the database.
    <br><br>
    You can manage food items, view customer orders,
    check pending orders and view customer records
    using the dashboard menu.
</div>


    </main>

</body>
</html>
```
