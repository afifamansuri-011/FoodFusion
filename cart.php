
<?php
session_start();

if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Update quantity or remove item
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $foodId = isset($_POST['food_id']) ? (int)$_POST['food_id'] : 0;

    if ($action === 'update' && isset($_SESSION['cart'][$foodId])) {
        $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;

        if ($quantity <= 0) {
            unset($_SESSION['cart'][$foodId]);
        } else {
            $_SESSION['cart'][$foodId]['quantity'] = min($quantity, 99);
        }
    }

    if ($action === 'remove') {
        unset($_SESSION['cart'][$foodId]);
    }

    header('Location: cart.php');
    exit;
}

$subtotal = 0;
$itemCount = 0;

foreach ($_SESSION['cart'] as $item) {
    $subtotal += (float)$item['price'] * (int)$item['quantity'];
    $itemCount += (int)$item['quantity'];
}

$delivery = $subtotal > 0 ? 30 : 0;
$total = $subtotal + $delivery;

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Your Cart | FoodFusion</title>

<style>
@import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700;800&display=swap');

:root {
    --orange: #e96f32;
    --dark: #30221c;
    --cream: #fff9f3;
    --muted: #83756c;
    --line: #f0e6dc;
}

* { box-sizing: border-box; margin: 0; padding: 0; }

body {
    font-family: 'DM Sans', Arial, sans-serif;
    color: var(--dark);
    background: #fffaf5;
}

a { text-decoration: none; color: inherit; }

.container {
    width: min(1050px, 92%);
    margin: auto;
}

header {
    background: white;
    border-bottom: 1px solid var(--line);
}

.nav {
    min-height: 75px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
}

.brand {
    font-size: 27px;
    font-weight: 800;
}

.brand span { color: var(--orange); }

.back {
    font-size: 13px;
    font-weight: 700;
}

main { padding: 45px 0 70px; }

.kicker {
    color: var(--orange);
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 2px;
}

h1 {
    font: 700 clamp(34px, 5vw, 46px) 'Playfair Display', Georgia, serif;
    margin: 10px 0;
}

.intro {
    color: var(--muted);
    font-size: 14px;
    margin-bottom: 28px;
}

.layout {
    display: grid;
    grid-template-columns: 1.6fr .9fr;
    gap: 24px;
    align-items: start;
}

.panel {
    background: white;
    border: 1px solid var(--line);
    border-radius: 16px;
    padding: 22px;
}

.item {
    display: grid;
    grid-template-columns: 100px 1fr;
    gap: 16px;
    padding: 18px 0;
    border-bottom: 1px solid var(--line);
}

.item:first-child { padding-top: 0; }
.item:last-child { border-bottom: 0; }

.item img {
    width: 100px;
    height: 100px;
    object-fit: cover;
    border-radius: 12px;
    background: var(--cream);
}

.item h3 { font-size: 16px; margin: 5px 0 8px; }

.price {
    color: var(--orange);
    font-weight: 800;
}

.item-bottom {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 10px;
    margin-top: 12px;
}

.qty {
    display: flex;
    align-items: center;
    gap: 7px;
}

.qty input {
    width: 58px;
    padding: 8px;
    border: 1px solid var(--line);
    border-radius: 7px;
}

.small-btn {
    padding: 8px 10px;
    border: 1px solid var(--line);
    background: white;
    border-radius: 7px;
    cursor: pointer;
    font-size: 12px;
    font-weight: 700;
}

.remove { color: #b8472b; }

.summary h2 { font-size: 19px; margin-bottom: 15px; }

.sumrow {
    display: flex;
    justify-content: space-between;
    gap: 12px;
    padding: 12px 0;
    font-size: 13px;
    color: var(--muted);
}

.sumrow.total {
    border-top: 1px solid var(--line);
    margin-top: 8px;
    padding-top: 18px;
    color: var(--dark);
    font-size: 17px;
    font-weight: 800;
}

.primary {
    display: block;
    text-align: center;
    background: var(--orange);
    color: white;
    border: 0;
    border-radius: 9px;
    padding: 14px;
    font-size: 13px;
    font-weight: 800;
    margin-top: 16px;
}

.primary:hover { background: #ce5820; }

.note {
    font-size: 11px;
    color: var(--muted);
    line-height: 1.7;
    margin-top: 12px;
}

.empty {
    text-align: center;
    padding: 40px 20px;
}

.empty .emoji { font-size: 45px; }

.empty h2 { margin: 14px 0 8px; }

.empty p {
    color: var(--muted);
    font-size: 13px;
    margin-bottom: 18px;
}

@media (max-width: 750px) {
    .layout { grid-template-columns: 1fr; }
    .item { grid-template-columns: 78px 1fr; }
    .item img { width: 78px; height: 86px; }
    .brand { font-size: 23px; }
    main { padding-top: 30px; }
}
</style>
</head>

<body>

<header>
    <div class="container nav">
        <a class="brand" href="index.php">Food<span>Fusion.</span></a>
        <a class="back" href="index.php#menu">← Continue Shopping</a>
    </div>
</header>

<main class="container">
    <div class="kicker">YOUR SELECTION</div>
    <h1>Your Shopping Cart</h1>
    <p class="intro">Review your favourite meals before checkout.</p>

    <?php if (empty($_SESSION['cart'])): ?>

        <div class="panel empty">
            <div class="emoji">🛒</div>
            <h2>Your cart is empty</h2>
            <p>Add delicious food from our menu to get started.</p>
            <a class="primary" href="index.php#menu">Explore Our Menu</a>
        </div>

    <?php else: ?>

        <div class="layout">
            <section class="panel">

                <?php foreach ($_SESSION['cart'] as $id => $item): ?>
                    <div class="item">

                        <img
                            src="<?= e($item['image_url'] ?? '') ?>"
                            alt="<?= e($item['name']) ?>"
                        >

                        <div>
                            <h3><?= e($item['name']) ?></h3>

                            <div class="price">
                                ₹<?= number_format((float)$item['price'], 2) ?>
                            </div>

                            <div class="item-bottom">

                                <form method="post" class="qty">
                                    <input type="hidden" name="action" value="update">
                                    <input type="hidden" name="food_id" value="<?= (int)$id ?>">

                                    <label for="qty<?= (int)$id ?>">Qty</label>

                                    <input
                                        id="qty<?= (int)$id ?>"
                                        type="number"
                                        name="quantity"
                                        min="0"
                                        max="99"
                                        value="<?= (int)$item['quantity'] ?>"
                                        required
                                    >

                                    <button class="small-btn" type="submit">
                                        Update
                                    </button>
                                </form>

                                <form method="post">
                                    <input type="hidden" name="action" value="remove">
                                    <input type="hidden" name="food_id" value="<?= (int)$id ?>">

                                    <button class="small-btn remove" type="submit">
                                        Remove
                                    </button>
                                </form>

                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>

            </section>

            <aside class="panel summary">
                <h2>Order Summary</h2>

                <div class="sumrow">
                    <span>Items (<?= $itemCount ?>)</span>
                    <span>₹<?= number_format($subtotal, 2) ?></span>
                </div>

                <div class="sumrow">
                    <span>Delivery Fee</span>
                    <span>₹<?= number_format($delivery, 2) ?></span>
                </div>

                <div class="sumrow total">
                    <span>Total</span>
                    <span>₹<?= number_format($total, 2) ?></span>
                </div>

                <a class="primary" href="checkout.php">
                    Proceed to Checkout →
                </a>

                <p class="note">
                    Delivery fee is ₹30 for this project demo.
                </p>
            </aside>
        </div>

    <?php endif; ?>
</main>

</body>
</html>