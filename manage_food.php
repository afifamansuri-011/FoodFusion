
<?php
session_start();

if (
    !isset($_SESSION["admin_logged_in"]) ||
    $_SESSION["admin_logged_in"] !== true
) {
    header("Location: login.php");
    exit;
}

// Database connection
$conn = new mysqli("localhost", "root", "", "foodfusion_db");
$conn->set_charset("utf8mb4");

if ($conn->connect_error) {
    die("Database connection failed. Please check XAMPP and database settings.");
}

$result = $conn->query("SELECT * FROM foods");
if (!$result) {
    die("Could not load food items. Please check your foods table.");
}

$columns = [];
if ($result->field_count > 0) {
    while ($field = $result->fetch_field()) {
        $columns[] = $field->name;
    }
    $result->data_seek(0);
}
$pkResult = $conn->query(
    "SHOW KEYS FROM foods WHERE Key_name = 'PRIMARY'"
);

$pkRow = $pkResult ? $pkResult->fetch_assoc() : null;

if (!$pkRow) {
    die("Foods table ka primary key nahi mila.");
}

$primaryKey = $pkRow["Column_name"];
?>


<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Food | FoodFusion</title>

<style>
* {
    box-sizing: border-box;
}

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
    margin: 0;
    color: #82746c;
}

.button {
    display: inline-block;
    padding: 12px 17px;
    border: none;
    border-radius: 8px;
    background: #e96b2c;
    color: white;
    text-decoration: none;
    font-weight: bold;
    cursor: pointer;
}

.table-box {
    background: white;
    padding: 20px;
    border-radius: 14px;
    box-shadow: 0 5px 20px rgba(48,34,28,.06);
    overflow-x: auto;
}


.table-box {
    background: white;
    padding: 20px;
    border-radius: 14px;
    box-shadow: 0 5px 20px rgba(48,34,28,.06);
    overflow-x: auto;
    width: 100%;
}

.table-box {
    width: 100%;
    overflow-x: auto;
    padding: 12px;
    background: white;
    border-radius: 14px;
}

.table-box {
    background: white;
    padding: 12px;
    border-radius: 14px;
    box-shadow: 0 5px 20px rgba(48,34,28,.06);
    width: 100%;
    overflow-x: auto;
}

table {
    width: max-content;
    min-width: 0;
    border-collapse: collapse;
    table-layout: auto;
}

th, td {
    padding: 12px 10px;
    text-align: left;
    vertical-align: middle;
    border-bottom: 1px solid #eee3dc;
    white-space: normal;
    word-break: normal;
    overflow-wrap: anywhere;
    line-height: 1.4;
}

th {
    background: #fff3e8;
}

td:nth-child(2),
td:nth-child(3) {
    max-width: 200px;
}

td:nth-child(6) {
    max-width: 220px;
}

td:last-child {
    min-width: 130px;
    white-space: nowrap;
}

td:last-child form {
    display: inline-block;
    margin: 0;
}

td:last-child a,
td:last-child button {
    display: inline-block;
    margin: 2px;
    padding: 8px 10px;
    white-space: nowrap;
    vertical-align: middle;
}

.empty {
    padding: 25px;
    text-align: center;
    color: #82746c;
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
    <a class="nav-link active" href="manage_food.php">🍔 Manage Food</a>
    <a class="nav-link" href="manage_orders.php">📦 Manage Orders</a>
    <a class="nav-link" href="manage_customers.php">👥 Customers</a>
    <a class="nav-link" href="../index.php">🌐 View Website</a>
    <a class="nav-link" href="logout.php">🚪 Logout</a>
</aside>

<main class="main">

    <div class="header">
        <div>
            <h1>Manage Food 🍔</h1>
            <p class="subtitle">View food items stored in your database.</p>
        </div>

        <a class="button" href="add_food.php">+ Add New Food</a>
    </div>

    <div class="table-box">
        
<table>
    <thead>
        <tr>
            <?php foreach ($columns as $column): ?>
                <th>
                    <?= htmlspecialchars($column, ENT_QUOTES, "UTF-8") ?>
                </th>
            <?php endforeach; ?>
            <th>Actions</th>
        </tr>
    </thead>

    <tbody>
        <?php if ($result->num_rows > 0): ?>
            <?php while ($food = $result->fetch_assoc()): ?>
                <tr>
                    <?php foreach ($columns as $column): ?>
                        <td>
                            <?= htmlspecialchars(
                                (string)($food[$column] ?? ""),
                                ENT_QUOTES,
                                "UTF-8"
                            ) ?>
                        </td>
                    <?php endforeach; ?>

                    <td>
                        <a
                            href="edit_food.php?id=<?= urlencode((string)$food[$primaryKey]) ?>"
                            style="background:#2980b9;color:white;padding:8px 12px;border-radius:6px;text-decoration:none;"
                        >Edit</a>

                        <form
                            method="POST"
                            action="delete_food.php"
                            onsubmit="return confirm('Kya aap ye food delete karna chahte ho?');"
                            style="display:inline;"
                        >
                            <input
                                type="hidden"
                                name="id"
                                value="<?= htmlspecialchars((string)$food[$primaryKey], ENT_QUOTES, 'UTF-8') ?>"
                            >

                            <button
                                type="submit"
                                style="background:#c0392b;color:white;padding:8px 12px;border:0;border-radius:6px;cursor:pointer;"
                            >Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td class="empty" colspan="<?= count($columns) + 1 ?>">
                    No food items found in the database.
                </td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>
    </div>

</main>

</body>
</html>
<?php
$conn->close();
?>

