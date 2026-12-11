
<?php
session_start();

if (empty($_SESSION["admin_logged_in"])) {
    header("Location: login.php");
    exit;
}

$conn = new mysqli("localhost", "root", "", "foodfusion_db");

if ($conn->connect_error) {
    die("Database connection failed.");
}

$conn->set_charset("utf8mb4");

$primaryResult = $conn->query(
    "SHOW KEYS FROM foods WHERE Key_name = 'PRIMARY'"
);
$primaryRow = $primaryResult ? $primaryResult->fetch_assoc() : null;

if (!$primaryRow) {
    die("Primary key not found in foods table.");
}

$primaryKey = $primaryRow["Column_name"];

$columnResult = $conn->query("SHOW COLUMNS FROM foods");
$columns = [];

while ($column = $columnResult->fetch_assoc()) {
    $columns[$column["Field"]] = $column;
}

$nameColumn = isset($columns["food_name"]) ? "food_name" :
    (isset($columns["name"]) ? "name" : "");

$priceColumn = isset($columns["price"]) ? "price" : "";

$descriptionColumn = isset($columns["description"]) ?
    "description" : "";

$categoryColumn = isset($columns["category"]) ?
    "category" : "";

$imageColumn = isset($columns["image"]) ? "image" :
    (isset($columns["image_path"]) ? "image_path" : "");

$id = (string)($_GET["id"] ?? $_POST["id"] ?? "");

if ($id === "") {
    die("Food ID is missing.");
}

$stmt = $conn->prepare(
    "SELECT * FROM foods WHERE `$primaryKey` = ? LIMIT 1"
);
$stmt->bind_param("s", $id);
$stmt->execute();
$food = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$food) {
    die("Food item not found.");
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $fields = [];

    if ($nameColumn !== "") {
        $fields[$nameColumn] = trim($_POST["food_name"] ?? "");
    }

    if ($priceColumn !== "") {
        $fields[$priceColumn] = trim($_POST["price"] ?? "");
    }

    if ($descriptionColumn !== "") {
        $fields[$descriptionColumn] =
            trim($_POST["description"] ?? "");
    }

    if ($categoryColumn !== "") {
        $fields[$categoryColumn] = trim($_POST["category"] ?? "");
    }

    if ($imageColumn !== "") {
        $fields[$imageColumn] = trim($_POST["image"] ?? "");
    }

    if (
        $nameColumn === "" ||
        $priceColumn === "" ||
        $fields[$nameColumn] === "" ||
        $fields[$priceColumn] === "" ||
        !is_numeric($fields[$priceColumn]) ||
        (float)$fields[$priceColumn] < 0
    ) {
        $message = "Enter a food name and a valid price.";
    } else {
        $setParts = [];

        foreach (array_keys($fields) as $field) {
            $setParts[] = "`$field` = ?";
        }

        $sql = "UPDATE foods SET " .
            implode(", ", $setParts) .
            " WHERE `$primaryKey` = ?";

        $update = $conn->prepare($sql);
        $values = array_values($fields);
        $values[] = $id;
        $types = str_repeat("s", count($values));

        $update->bind_param($types, ...$values);

        if ($update->execute()) {
            $update->close();
            $conn->close();

            header("Location: manage_food.php?updated=1");
            exit;
        }

        $message = "Food could not be updated.";
        $update->close();
    }

    foreach ($fields as $field => $value) {
        $food[$field] = $value;
    }
}

function safeValue($value) {
    return htmlspecialchars(
        (string)$value,
        ENT_QUOTES,
        "UTF-8"
    );
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Edit Food | FoodFusion</title>

<style>
* {
    box-sizing: border-box;
}

body {
    margin: 0;
    padding: 25px;
    background: #fff7f0;
    font-family: Arial, sans-serif;
    color: #30221c;
}

.form-box {
    max-width: 600px;
    margin: 20px auto;
    padding: 30px;
    background: white;
    border-radius: 16px;
    box-shadow: 0 8px 30px rgba(0,0,0,.08);
}

h1 {
    color: #e96b2c;
}

label {
    display: block;
    margin: 16px 0 7px;
    font-weight: bold;
}

input, textarea {
    width: 100%;
    padding: 12px;
    border: 1px solid #ddd;
    border-radius: 8px;
    font: inherit;
}

textarea {
    min-height: 90px;
}

button, .back {
    display: inline-block;
    margin-top: 20px;
    padding: 13px 18px;
    background: #e96b2c;
    color: white;
    border: none;
    border-radius: 8px;
    text-decoration: none;
    font-weight: bold;
    cursor: pointer;
}

.back {
    background: #30221c;
    margin-left: 8px;
}

.message {
    background: #fff0e5;
    padding: 12px;
    border-radius: 8px;
}
</style>
</head>

<body>
<div class="form-box">
    <h1>🍔 Edit Food</h1>
    <p>Update your food details below.</p>

    <?php if ($message !== ""): ?>
        <p class="message"><?= safeValue($message) ?></p>
    <?php endif; ?>

    <form method="POST">
        <input type="hidden" name="id"
               value="<?= safeValue($id) ?>">

        <?php if ($nameColumn !== ""): ?>
            <label for="food_name">Food Name</label>
            <input id="food_name" name="food_name" required
                   value="<?= safeValue($food[$nameColumn] ?? "") ?>">
        <?php endif; ?>

        <?php if ($priceColumn !== ""): ?>
            <label for="price">Price (₹)</label>
            <input id="price" type="number" name="price"
                   min="0" step="0.01" required
                   value="<?= safeValue($food[$priceColumn] ?? "") ?>">
        <?php endif; ?>

        <?php if ($descriptionColumn !== ""): ?>
            <label for="description">Description</label>
            <textarea id="description" name="description"><?= safeValue($food[$descriptionColumn] ?? "") ?></textarea>
        <?php endif; ?>

        <?php if ($categoryColumn !== ""): ?>
            <label for="category">Category</label>
            <input id="category" name="category"
                   value="<?= safeValue($food[$categoryColumn] ?? "") ?>">
        <?php endif; ?>

        <?php if ($imageColumn !== ""): ?>
            <label for="image">Image Path</label>
            <input id="image" name="image"
                   value="<?= safeValue($food[$imageColumn] ?? "") ?>">
        <?php endif; ?>

        <button type="submit">Save Changes</button>
        <a class="back" href="manage_food.php">Cancel</a>
    </form>
</div>
</body>
</html>

<?php $conn->close(); ?>

