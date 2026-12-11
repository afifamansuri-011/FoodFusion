
<?php
session_start();

if (
    !isset($_SESSION["admin_logged_in"]) ||
    $_SESSION["admin_logged_in"] !== true
) {
    header("Location: login.php");
    exit;
}

$conn = new mysqli("localhost", "root", "", "foodfusion_db");

if ($conn->connect_error) {
    die("Database connection failed.");
}

$conn->set_charset("utf8mb4");

$message = "";
$columns = [];

$columnResult = $conn->query("SHOW COLUMNS FROM foods");

if (!$columnResult) {
    die("Could not read the foods table.");
}

while ($column = $columnResult->fetch_assoc()) {
    $columns[$column["Field"]] = $column;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $foodName = trim($_POST["food_name"] ?? "");
    $price = trim($_POST["price"] ?? "");
    $description = trim($_POST["description"] ?? "");
    $category = trim($_POST["category"] ?? "");
    $image = trim($_POST["image"] ?? "");

    // Adjust these names if your database uses different column names.
    $nameColumn = isset($columns["food_name"]) ? "food_name" :
        (isset($columns["name"]) ? "name" : "");

    $priceColumn = isset($columns["price"]) ? "price" : "";

    $descriptionColumn = isset($columns["description"]) ?
        "description" : "";

    $categoryColumn = isset($columns["category"]) ?
        "category" : "";

    $imageColumn = isset($columns["image"]) ? "image" :
        (isset($columns["image_path"]) ? "image_path" : "");

    $fields = [];
    $values = [];

    if ($nameColumn !== "" && $foodName !== "") {
        $fields[$nameColumn] = $foodName;
    }

    if ($priceColumn !== "" && $price !== "" && is_numeric($price) && (float)$price >= 0) {
        $fields[$priceColumn] = $price;
    }

    if ($descriptionColumn !== "") {
        $fields[$descriptionColumn] = $description;
    }

    if ($categoryColumn !== "" && $category !== "") {
        $fields[$categoryColumn] = $category;
    }

    if ($imageColumn !== "" && $image !== "") {
        $fields[$imageColumn] = $image;
    }

    // Fill other required columns that have no database default.
    foreach ($columns as $columnName => $columnInfo) {
        if (
            !isset($fields[$columnName]) &&
            $columnInfo["Null"] === "NO" &&
            $columnInfo["Default"] === null &&
            stripos($columnInfo["Extra"], "auto_increment") === false &&
            $columnName !== "id"
        ) {
            if ($columnName === "food_name" || $columnName === "name") {
                $fields[$columnName] = $foodName;
            } elseif ($columnName === "price") {
                $fields[$columnName] = $price;
            } elseif ($columnName === "description") {
                $fields[$columnName] = $description;
            } elseif ($columnName === "category") {
                $fields[$columnName] = $category;
            } elseif ($columnName === "image" || $columnName === "image_path") {
                $fields[$columnName] = $image;
            } else {
                $fields[$columnName] = "";
            }
        }
    }

    if ($nameColumn === "" || $priceColumn === "") {
        $message = "Your foods table must have food_name (or name) and price columns.";
    } elseif ($foodName === "" || $price === "" || !is_numeric($price) || (float)$price < 0) {
        $message = "Please enter a food name and a valid price.";
    } else {
        $fieldNames = array_keys($fields);
        $placeholders = array_fill(0, count($fieldNames), "?");

        $sql = "INSERT INTO foods (`" .
            implode("`, `", $fieldNames) .
            "`) VALUES (" . implode(", ", $placeholders) . ")";

        $stmt = $conn->prepare($sql);

        if ($stmt) {
            $types = str_repeat("s", count($fields));
            $values = array_values($fields);
            $stmt->bind_param($types, ...$values);

            if ($stmt->execute()) {
                header("Location: manage_food.php?added=1");
                exit;
            } else {
                $message = "Could not add food: " . $stmt->error;
            }

            $stmt->close();
        } else {
            $message = "Could not prepare the database query.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Add Food | FoodFusion</title>
<style>
* { box-sizing: border-box; }

body {
    margin: 0;
    padding: 25px;
    background: #fff7f0;
    font-family: Arial, sans-serif;
    color: #30221c;
}

.form-box {
    max-width: 650px;
    margin: 20px auto;
    padding: 30px;
    background: white;
    border-radius: 16px;
    box-shadow: 0 8px 30px rgba(0,0,0,.08);
}

h1 { color: #e96b2c; }

label {
    display: block;
    margin: 18px 0 7px;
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
    min-height: 100px;
    resize: vertical;
}

button, .back {
    display: inline-block;
    margin-top: 20px;
    padding: 13px 18px;
    background: #e96b2c;
    color: white;
    border: 0;
    border-radius: 8px;
    text-decoration: none;
    font-weight: bold;
    cursor: pointer;
}

.back {
    margin-left: 8px;
    background: #30221c;
}

.message {
    padding: 12px;
    background: #fff0e5;
    border-radius: 8px;
    color: #9b431a;
}
</style>
</head>
<body>

<div class="form-box">
    <h1>🍔 Add New Food</h1>
    <p>Enter the details of your food item.</p>

    <?php if ($message !== ""): ?>
        <p class="message">
            <?= htmlspecialchars($message, ENT_QUOTES, "UTF-8") ?>
        </p>
    <?php endif; ?>

    <form method="POST">
        <label for="food_name">Food Name</label>
        <input type="text" id="food_name" name="food_name"
               placeholder="e.g. Veg Burger" required>

        <label for="price">Price (₹)</label>
        <input type="number" id="price" name="price"
               min="0" step="0.01" placeholder="e.g. 120" required>

        <label for="description">Description</label>
        <textarea id="description" name="description"
                  placeholder="Describe the food"></textarea>

        <label for="category">Category</label>
        <input type="text" id="category" name="category"
               placeholder="e.g. Burger">

        <label for="image">Image Path</label>
        <input type="text" id="image" name="image"
               placeholder="e.g. images/burger.jpg">

        <button type="submit">Save Food</button>
        <a class="back" href="manage_food.php">Back to Food List</a>
    </form>
</div>

</body>
</html>
<?php $conn->close(); ?>
