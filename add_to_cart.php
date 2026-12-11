
<?php
session_start();
header('Content-Type: application/json');

require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode([
        'success' => false,
        'message' => 'Invalid request.'
    ]);
    exit;
}

$foodName = trim($_POST['food_name'] ?? '');

if ($foodName === '') {
    echo json_encode([
        'success' => false,
        'message' => 'Food name is missing.'
    ]);
    exit;
}

$stmt = $conn->prepare(
    "SELECT id, name, price, image_url
     FROM foods
     WHERE LOWER(name) = LOWER(?)
       AND is_available = 1
     LIMIT 1"
);

$stmt->bind_param('s', $foodName);
$stmt->execute();

$result = $stmt->get_result();
$food = $result->fetch_assoc();
$stmt->close();

if (!$food) {
    echo json_encode([
        'success' => false,
        'message' => 'Food not found in database. Check the foods table.'
    ]);
    exit;
}

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$id = (int)$food['id'];

if (isset($_SESSION['cart'][$id])) {
    $_SESSION['cart'][$id]['quantity']++;
} else {
    $_SESSION['cart'][$id] = [
        'id' => $id,
        'name' => $food['name'],
        'price' => (float)$food['price'],
        'image' => $food['image_url'] ?? '',
        'image_url' => $food['image_url'] ?? '',
        'quantity' => 1
    ];
}

$count = 0;

foreach ($_SESSION['cart'] as $item) {
    $count += (int)$item['quantity'];
}

echo json_encode([
    'success' => true,
    'message' => $food['name'] . ' added to cart!',
    'count' => $count
]);
?>