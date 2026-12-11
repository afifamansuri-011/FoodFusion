
<?php
session_start();
require_once 'db.php';

// Only logged-in sellers can access this page
if (!isset($_SESSION['seller_id'])) {
    header('Location: seller_login.php');
    exit;
}

$sellerId = (int) $_SESSION['seller_id'];
$kitchenName = $_SESSION['kitchen_name'] ?? 'My Kitchen';
$message = '';
$messageType = 'success';

// Add new food
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_food'])) {
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $category = $_POST['category'] ?? '';
    $price = filter_var($_POST['price'] ?? '', FILTER_VALIDATE_FLOAT);
    $image = trim($_POST['image_url'] ?? '');

    $allowedCategories = [
        'simple', 'healthy', 'fastfood', 'fasting', 'diabetic'
    ];

    if ($name === '' || $description === '' ||
        !in_array($category, $allowedCategories, true) ||
        $price === false || $price <= 0) {
        $message = 'Please enter valid food details and price.';
        $messageType = 'error';
    } elseif ($image !== '' &&
        (!filter_var($image, FILTER_VALIDATE_URL) ||
         !in_array(strtolower(parse_url($image, PHP_URL_SCHEME) ?? ''),
                   ['http', 'https'], true))) {
        $message = 'Please enter a valid image URL beginning with http:// or https://.';
        $messageType = 'error';
    } else {
        $stmt = $conn->prepare(
            "INSERT INTO foods
            (name, description, category, price, image_url, is_available, seller_id)
            VALUES (?, ?, ?, ?, ?, 1, ?)"
        );

        $stmt->bind_param(
            "sssdsi",
            $name,
            $description,
            $category,
            $price,
            $image,
            $sellerId
        );

        if ($stmt->execute()) {
            header('Location: seller_dashboard.php?added=1');
            exit;
        } else {
            $message = 'Food could not be added. Please try again.';
            $messageType = 'error';
        }

        $stmt->close();
    }
}


 // Toggle food availability, only for this seller's food
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['toggle_food'])) {
    $foodId = (int) ($_POST['food_id'] ?? 0);

    $stmt = $conn->prepare(
        "UPDATE foods
         SET is_available = IF(is_available = 1, 0, 1)
         WHERE id = ? AND seller_id = ?"
    );

    $stmt->bind_param("ii", $foodId, $sellerId);
    $stmt->execute();
    $stmt->close();

    header('Location: seller_dashboard.php');
    exit;
}


if (isset($_GET['added'])) {
    $message = 'Food added successfully!';
}

$stmt = $conn->prepare(
    "SELECT id, name, description, category, price, image_url, is_available
     FROM foods WHERE seller_id = ? ORDER BY id DESC"
);
$stmt->bind_param("i", $sellerId);
$stmt->execute();
$foods = $stmt->get_result();
$totalFoods = $foods->num_rows;

function h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Seller Dashboard | FoodFusion</title>
<style>
*{box-sizing:border-box}
body{margin:0;font-family:Arial,sans-serif;background:#fff8ef;color:#302b27}
header{background:#fff;padding:18px 6%;display:flex;justify-content:space-between;
align-items:center;gap:15px;box-shadow:0 2px 12px #0000000b}
.logo{font-size:23px;font-weight:bold;color:#d96b27}
a{color:#d96b27;text-decoration:none}
.logout{padding:10px 15px;border:1px solid #e87932;border-radius:8px}
main{max-width:1100px;margin:30px auto;padding:0 20px}
.welcome{background:#fff0df;padding:25px;border-radius:16px;margin-bottom:25px}
.welcome h1{margin:0 0 8px;font-size:28px}
.muted{color:#777;line-height:1.5}
.layout{display:grid;grid-template-columns:minmax(280px, .85fr) minmax(300px, 1.15fr);gap:22px}
.panel{background:white;padding:24px;border-radius:16px;box-shadow:0 5px 22px #00000008}
h2{margin-top:0}
label{display:block;font-weight:bold;margin:15px 0 7px}
input,select,textarea{width:100%;padding:12px;border:1px solid #ddd;
border-radius:8px;font-size:15px;background:white}
textarea{min-height:85px;resize:vertical}
button,.primary{border:0;background:#e87932;color:white;padding:12px 16px;
border-radius:8px;font-weight:bold;cursor:pointer}
button{margin-top:15px}
.primary{display:inline-block}
.message{padding:12px;border-radius:8px;margin-bottom:18px}
.success{background:#e8f7e9;color:#20652a}
.error{background:#ffeded;color:#a12222}
.food{border:1px solid #eee;border-radius:12px;padding:14px;margin-top:13px}
.food img{width:100%;height:150px;object-fit:cover;border-radius:8px}
.food h3{margin-bottom:6px}
.food form{display:inline-block}
.small{font-size:13px;color:#777}
@media(max-width:750px){.layout{grid-template-columns:1fr}header{padding:15px 5%}}
</style>
</head>
<body>
<header>
    <div class="logo">🍲 FoodFusion</div>
    <a class="logout" href="seller_login.php">Seller Login</a>
</header>

<main>
    <section class="welcome">
        <h1>Welcome, <?= h($kitchenName) ?>! 👋</h1>
        <p class="muted">Manage your homemade food and make it available to FoodFusion customers.</p>
        <strong>Total food items: <?= $totalFoods ?></strong>
    </section>

    <?php if ($message !== ''): ?>
        <div class="message <?= h($messageType) ?>"><?= h($message) ?></div>
    <?php endif; ?>

    <div class="layout">
        <section class="panel">
            <h2>➕ Add New Food</h2>
            <p class="muted">Enter the details of the food you want to sell.</p>

            <form method="POST">
                <label for="name">Food Name</label>
                <input id="name" name="name" required maxlength="150"
                       placeholder="e.g. Homemade Gujarati Thali">

                <label for="description">Description</label>
                <textarea id="description" name="description" required
                          placeholder="Describe your food"></textarea>

                <label for="category">Food Category</label>
                <select id="category" name="category" required>
                    <option value="">Select category</option>
                    <option value="simple">Simple Food</option>
                    <option value="healthy">Healthy Food</option>
                    <option value="fastfood">Fast Food</option>
                    <option value="fasting">Fasting Food</option>
                    <option value="diabetic">Diabetic-Friendly</option>
                </select>

                <label for="price">Price (₹)</label>
                <input id="price" type="number" name="price"
                       min="1" step="0.01" required placeholder="150">

                <label for="image_url">Food Image URL (optional)</label>
                <input id="image_url" type="url" name="image_url"
                       placeholder="https://example.com/food.jpg">

                <button type="submit" name="add_food" value="1">
                    Add Food to Menu
                </button>
            </form>
        </section>

        <section class="panel">
            <h2>🍽️ My Food Items</h2>
            <p class="muted">Your own listed foods will appear here.</p>

            <?php if ($totalFoods === 0): ?>
                <p>No food added yet. Use the form to add your first food!</p>
            <?php else: ?>
                <?php while ($food = $foods->fetch_assoc()): ?>
                    <article class="food">
                        <?php if (!empty($food['image_url'])): ?>
                            <img src="<?= h($food['image_url']) ?>"
                                 alt="<?= h($food['name']) ?>" loading="lazy">
                        <?php endif; ?>

                        <h3><?= h($food['name']) ?></h3>
                        <p class="muted"><?= h($food['description']) ?></p>
                        <p><strong>₹<?= number_format((float)$food['price'], 2) ?></strong></p>
                        <p class="small">Category: <?= h($food['category']) ?></p>
                        <p>
                            Status:
                            <strong><?= $food['is_available'] ? 'Available' : 'Unavailable' ?></strong>
                        </p>

                        <form method="POST">
                            <input type="hidden" name="food_id"
                                   value="<?= (int)$food['id'] ?>">
                            <button type="submit" name="toggle_food" value="1">
                                <?= $food['is_available'] ? 'Mark Unavailable' : 'Make Available' ?>
                            </button>
                        </form>
                    </article>
                <?php endwhile; ?>
            <?php endif; ?>
        </section>
    </div>

    <p style="margin-top:25px"><a href="index.php">← View Customer Homepage</a></p>
</main>
</body>
</html>
<?php $stmt->close(); ?>
