
<?php
session_start();

if (
    !isset($_SESSION["admin_logged_in"]) ||
    $_SESSION["admin_logged_in"] !== true
) {
    header("Location: login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST" || !isset($_POST["id"])) {
    header("Location: manage_food.php");
    exit;
}

$conn = new mysqli("localhost", "root", "", "foodfusion_db");

if ($conn->connect_error) {
    die("Database connection failed.");
}

$conn->set_charset("utf8mb4");

// Automatically find the primary key column
$primaryResult = $conn->query(
    "SHOW KEYS FROM foods WHERE Key_name = 'PRIMARY'"
);

$primaryRow = $primaryResult
    ? $primaryResult->fetch_assoc()
    : null;

if (!$primaryRow) {
    $conn->close();
    die("Primary key not found in foods table.");
}

$primaryKey = $primaryRow["Column_name"];
$id = (string)$_POST["id"];

$sql = "DELETE FROM foods WHERE `$primaryKey` = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $id);

if ($stmt->execute()) {
    $stmt->close();
    $conn->close();

    header("Location: manage_food.php?deleted=1");
    exit;
}

$stmt->close();
$conn->close();

die("Food could not be deleted. Please check your database.");
?>

