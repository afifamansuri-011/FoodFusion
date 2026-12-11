
<?php
session_start();
require_once 'db.php';

$isLoggedIn = isset($_SESSION['user_id']);
$userName = $_SESSION['user_name'] ?? '';

$cartCount = 0;
if (isset($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $cartCount += (int)($item['quantity'] ?? 0);
    }
}

$categories = [
    'simple' => ['Simple Food', '🍛', 'Everyday comfort meals'],
    'cloud' => ['Cloud Kitchen', '👨‍🍳', 'Special kitchen favourites'],
    'healthy' => ['Healthy Food', '🥗', 'Feel-good food choices'],
    'fastfood' => ['Fast Food', '🍔', 'Burgers, pizza and more'],
    'fasting' => ['Fasting Food', '🌿', 'Fasting favourites'],
    'diabetic' => ['Diabetic-Friendly', '🥦', 'Mindful food choices']
];

$type = strtolower(trim($_GET['type'] ?? ''));

if (!isset($categories[$type])) {
    header('Location: index.php');
    exit;
}

[$categoryName, $emoji, $categoryDescription] = $categories[$type];

$stmt = $conn->prepare(
    "SELECT id, name, description, category, price, image_url
     FROM foods
     WHERE is_available = 1 AND LOWER(category) = ?
     ORDER BY id DESC"
);
$stmt->bind_param('s', $type);
$stmt->execute();
$result = $stmt->get_result();

$foods = [];
while ($row = $result->fetch_assoc()) {
    $foods[] = $row;
}

$categoryImages = [
    'simple' => 'https://images.unsplash.com/photo-1546833999-b9f581a1996d?auto=format&fit=crop&w=800&q=80',
    'cloud' => 'https://images.unsplash.com/photo-1473093295043-cdd812d0e601?auto=format&fit=crop&w=800&q=80',
    'healthy' => 'https://images.unsplash.com/photo-1512621776951-a57141f2eefd?auto=format&fit=crop&w=800&q=80',
    'fastfood' => 'https://images.unsplash.com/photo-1568901346375-23c9450c58cd?auto=format&fit=crop&w=800&q=80',
    'fasting' => 'https://images.unsplash.com/photo-1547592180-85f173990554?auto=format&fit=crop&w=800&q=80',
    'diabetic' => 'https://images.unsplash.com/photo-1512621776951-a57141f2eefd?auto=format&fit=crop&w=800&q=80'
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($categoryName) ?> | FoodFusion</title>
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
body { font-family: 'DM Sans', Arial, sans-serif; color: var(--dark); background: #fffaf5; }
a { color: inherit; text-decoration: none; }
button { font: inherit; cursor: pointer; }
.container { width: min(1180px, 92%); margin: auto; }

.topbar { background: var(--dark); color: #fff3e8; text-align: center; padding: 10px; font-size: 12px; }
.topbar span { color: #ffb37e; font-weight: 800; }

header { background: white; border-bottom: 1px solid var(--line); }
.nav { min-height: 76px; display: flex; align-items: center; justify-content: space-between; gap: 18px; flex-wrap: wrap; }
.brand { font-size: 27px; font-weight: 800; letter-spacing: -1px; }
.brand span { color: var(--orange); }
.navlinks, .navright { display: flex; align-items: center; gap: 18px; flex-wrap: wrap; }
.navlinks { font-size: 13px; font-weight: 700; }
.navlinks a:hover { color: var(--orange); }
.navbtn { border: 1px solid var(--line); border-radius: 25px; padding: 10px 14px; font-size: 12px; font-weight: 700; background: white; }
.cart-count { display: inline-grid; place-items: center; width: 21px; height: 21px; margin-left: 4px; border-radius: 50%; background: #fff0e5; color: #b94c17; }

.page-head { background: var(--cream); padding: 48px 0; }
.back { display: inline-block; color: var(--orange); font-size: 13px; font-weight: 800; margin-bottom: 20px; }
.kicker { color: var(--orange); font-size: 11px; font-weight: 800; letter-spacing: 2px; margin-bottom: 10px; text-transform: uppercase; }
h1 { font-family: 'Playfair Display', Georgia, serif; font-size: clamp(34px, 5vw, 52px); margin-bottom: 12px; }
.page-head p { color: var(--muted); font-size: 14px; line-height: 1.8; }

.menu { padding: 45px 0 75px; }
.menu-top { display: flex; justify-content: space-between; align-items: center; gap: 15px; margin-bottom: 25px; flex-wrap: wrap; }
.menu-top h2 { font-family: 'Playfair Display', Georgia, serif; font-size: 27px; }
.menu-top p { color: var(--muted); font-size: 12px; margin-top: 6px; }
.search { padding: 12px 15px; border: 1px solid var(--line); border-radius: 9px; background: white; width: min(300px, 100%); }

.food-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 23px; }
.food-card { background: white; border: 1px solid var(--line); border-radius: 16px; overflow: hidden; }
.food-img-wrap { height: 210px; position: relative; background: #f6e9dd; }
.food-img { width: 100%; height: 100%; object-fit: cover; }
.food-tag { position: absolute; top: 12px; left: 12px; background: white; padding: 7px 10px; border-radius: 20px; font-size: 10px; font-weight: 800; }
.food-info { padding: 18px; }
.food-meta { color: var(--muted); font-size: 11px; margin-bottom: 10px; }
.food-info h3 { font-size: 17px; margin-bottom: 8px; }
.food-info p { color: var(--muted); font-size: 12px; line-height: 1.7; min-height: 40px; }
.food-bottom { display: flex; justify-content: space-between; align-items: center; gap: 10px; margin-top: 17px; }
.price { font-size: 19px; font-weight: 800; }
.price small { color: var(--muted); font-size: 10px; font-weight: 500; }
.add-btn { border: 0; border-radius: 8px; background: var(--orange); color: white; padding: 11px 14px; font-size: 12px; font-weight: 800; }
.add-btn:disabled { opacity: .65; cursor: wait; }

.empty { display: none; padding: 45px 15px; background: white; border: 1px solid var(--line); border-radius: 15px; text-align: center; color: var(--muted); line-height: 1.8; }
.empty a { display: inline-block; margin-top: 12px; color: var(--orange); font-weight: 800; }

.toast { position: fixed; bottom: 22px; right: 22px; z-index: 10; display: none; background: var(--dark); color: white; padding: 14px 18px; border-radius: 10px; font-size: 13px; }

footer { background: var(--dark); color: white; padding: 25px 0; font-size: 12px; }
.footer-inner { display: flex; justify-content: space-between; gap: 15px; flex-wrap: wrap; }
footer p { color: #d1c2b7; }

@media(max-width: 850px) {
    .food-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
}
@media(max-width: 580px) {
    .nav { padding: 15px 0; }
    .navlinks, .navright { gap: 10px; }
    .navlinks { width: 100%; }
    .food-grid { grid-template-columns: 1fr; }
    .food-img-wrap { height: 235px; }
}

/* ===== Food Details Popup ===== */

.food-modal {
    display: none;
    position: fixed;
    inset: 0;
    z-index: 1000;
    background: rgba(25, 18, 14, 0.7);
    padding: 20px;
    align-items: center;
    justify-content: center;
}

.food-modal.show {
    display: flex;
}

.modal-box {
    position: relative;
    background: #ffffff;
    width: min(780px, 100%);
    max-height: 90vh;
    overflow-y: auto;
    overflow-x: hidden;
    border-radius: 20px;
    display: grid;
    grid-template-columns: 1fr 1fr;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.25);
}

.modal-image {
    width: 100%;
    height: 100%;
    min-height: 330px;
    object-fit: cover;
    display: block;
}

.modal-content {
    padding: 30px 24px;
}

.modal-close {
    position: absolute;
    top: 12px;
    right: 12px;
    width: 36px;
    height: 36px;
    border: none;
    border-radius: 50%;
    background: #ffffff;
    color: #30221c;
    font-size: 25px;
    cursor: pointer;
    z-index: 2;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.12);
}

.modal-category {
    color: var(--orange);
    font-size: 12px;
    font-weight: 800;
    margin-bottom: 12px;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.modal-title {
    font-family: 'Playfair Display', Georgia, serif;
    font-size: 27px;
    color: var(--dark);
    margin-bottom: 12px;
}

.modal-description {
    color: var(--muted);
    font-size: 14px;
    line-height: 1.8;
    margin-bottom: 20px;
}

.modal-price {
    font-size: 25px;
    font-weight: 800;
    color: var(--orange);
    margin-bottom: 22px;
}

.quantity-row {
    display: flex;
    align-items: center;
    gap: 16px;
    margin-bottom: 20px;
}

.quantity-row button {
    width: 36px;
    height: 36px;
    border: 1px solid var(--line);
    border-radius: 8px;
    background: var(--cream);
    color: var(--dark);
    font-size: 20px;
    cursor: pointer;
}

.quantity-value {
    font-weight: 800;
    min-width: 20px;
    text-align: center;
}

.modal-add {
    width: 100%;
    padding: 14px;
    background: var(--orange);
    color: #ffffff;
    border: none;
    border-radius: 9px;
    font-weight: 800;
    cursor: pointer;
    transition: background 0.2s ease;
}

.modal-add:hover {
    background: #cf5923;
}

.modal-add:disabled {
    opacity: 0.65;
    cursor: wait;
}

/* Mobile Responsive */
@media (max-width: 580px) {
    .food-modal {
        padding: 12px;
    }

    .modal-box {
        grid-template-columns: 1fr;
        max-height: 94vh;
    }

    .modal-image {
        height: 220px;
        min-height: 220px;
    }

    .modal-content {
        padding: 22px;
    }

    .modal-title {
        font-size: 23px;
    }
}
</style>
</head>
<body>

<div class="topbar">GOOD FOOD, GOOD MOOD — <span>10% OFF</span> YOUR FIRST ORDER</div>

<header>
    <div class="container nav">
        <a href="index.php" class="brand">Food<span>Fusion.</span></a>

        <nav class="navlinks">
            <a href="index.php">Home</a>
            <a href="index.php#categories">Categories</a>
            <a href="index.php#about">About Us</a>
        </nav>

        <div class="navright">
            <?php if ($isLoggedIn): ?>
                <a class="navbtn" href="index.php">Hi, <?= htmlspecialchars($userName, ENT_QUOTES, 'UTF-8') ?></a>
            <?php else: ?>
                <a class="navbtn" href="login.php">Login</a>
                <a class="navbtn" href="register.php">Join Us</a>
            <?php endif; ?>
            <a class="navbtn" href="cart.php">🛒 Cart <span class="cart-count" id="cartCount"><?= $cartCount ?></span></a>
        </div>
    </div>
</header>

<section class="page-head">
    <div class="container">
        <a href="index.php#categories" class="back">← Back to Categories</a>
        <div class="kicker">EXPLORE YOUR TASTE</div>
        <h1><?= htmlspecialchars($emoji) ?> <?= htmlspecialchars($categoryName) ?></h1>
        <p><?= htmlspecialchars($categoryDescription) ?></p>
    </div>
</section>

<main class="menu">
    <div class="container">
        <div class="menu-top">
            <div>
                <h2>Explore the Menu</h2>
                <p><?= count($foods) ?> food item(s) in this category</p>
            </div>
            <input class="search" type="search" id="foodSearch" placeholder="Search in this category...">
        </div>

        <div class="food-grid" id="foodGrid">
            <?php foreach ($foods as $food): ?>
                <?php
                    $foodName = $food['name'] ?? 'Food Item';
                    $description = $food['description'] ?: 'A delicious choice from FoodFusion.';
                    $price = (float)$food['price'];
                    $image = trim($food['image_url'] ?? '');

                    if ($image === '') {
                        $image = $categoryImages[$type];
                    }
                ?>
                <article class="food-card"
    data-name="<?= htmlspecialchars(strtolower($foodName), ENT_QUOTES, 'UTF-8') ?>"
    data-food-name="<?= htmlspecialchars($foodName, ENT_QUOTES, 'UTF-8') ?>"
    data-description="<?= htmlspecialchars($description, ENT_QUOTES, 'UTF-8') ?>"
    data-price="<?= htmlspecialchars((string)$price, ENT_QUOTES, 'UTF-8') ?>"
    data-image="<?= htmlspecialchars($image, ENT_QUOTES, 'UTF-8') ?>"
    data-category="<?= htmlspecialchars($categoryName, ENT_QUOTES, 'UTF-8') ?>"
    tabindex="0"
    role="button"
    aria-label="View <?= htmlspecialchars($foodName, ENT_QUOTES, 'UTF-8') ?> details">
                    <div class="food-img-wrap">
                        <img class="food-img"
                             src="<?= htmlspecialchars($image, ENT_QUOTES, 'UTF-8') ?>"
                             alt="<?= htmlspecialchars($foodName, ENT_QUOTES, 'UTF-8') ?>"
                             loading="lazy">
                        <span class="food-tag">FRESH PICK</span>
                    </div>

                    <div class="food-info">
                        <div class="food-meta"><?= htmlspecialchars($emoji) ?> <?= htmlspecialchars($categoryName) ?></div>
                        <h3><?= htmlspecialchars($foodName, ENT_QUOTES, 'UTF-8') ?></h3>
                        <p><?= htmlspecialchars($description, ENT_QUOTES, 'UTF-8') ?></p>
                        <div class="food-bottom">
                            <div class="price">₹<?= number_format($price, 2) ?> <small>/ item</small></div>
                            <button class="add-btn" type="button">+ Add</button>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>

        <div class="empty" id="emptyMessage">
            Is category mein abhi koi food item nahi hai, ya search match nahi hua. 😊
            <br><a href="index.php#categories">← Back to Categories</a>
        </div>
    </div>
</main>

/* Food Details Popup */
.food-modal {
    display: none;
    position: fixed;
    inset: 0;
    z-index: 1000;
    background: rgba(25, 18, 14, 0.7);
    padding: 20px;
    align-items: center;
    justify-content: center;
}

.food-modal.show {
    display: flex;
}

.modal-box {
    position: relative;
    background: #fff;
    width: min(780px, 100%);
    max-height: 90vh;
    overflow-y: auto;
    border-radius: 20px;
    display: grid;
    grid-template-columns: 1fr 1fr;
    overflow-x: hidden;
}

.modal-image {
    width: 100%;
    height: 100%;
    min-height: 330px;
    object-fit: cover;
}

.modal-content {
    padding: 30px 24px;
}

.modal-close {
    position: absolute;
    top: 12px;
    right: 12px;
    width: 36px;
    height: 36px;
    border: 0;
    border-radius: 50%;
    background: white;
    font-size: 23px;
    cursor: pointer;
    z-index: 2;
}

.modal-category {
    color: var(--orange);
    font-size: 12px;
    font-weight: 800;
    margin-bottom: 12px;
}

.modal-title {
    font-family: 'Playfair Display', Georgia, serif;
    font-size: 27px;
    margin-bottom: 12px;
}

.modal-description {
    color: var(--muted);
    font-size: 14px;
    line-height: 1.8;
    margin-bottom: 20px;
}

.modal-price {
    font-size: 25px;
    font-weight: 800;
    margin-bottom: 22px;
}

.quantity-row {
    display: flex;
    align-items: center;
    gap: 16px;
    margin-bottom: 20px;
}

.quantity-row button {
    width: 36px;
    height: 36px;
    border: 1px solid var(--line);
    border-radius: 8px;
    background: var(--cream);
    font-size: 20px;
}

.quantity-value {
    font-weight: 800;
    min-width: 20px;
    text-align: center;
}

.modal-add {
    width: 100%;
    padding: 14px;
    background: var(--orange);
    color: white;
    border: 0;
    border-radius: 9px;
    font-weight: 800;
}

.modal-add:disabled {
    opacity: .65;
    cursor: wait;
}

@media(max-width: 580px) {
    .modal-box {
        grid-template-columns: 1fr;
    }

    .modal-image {
        height: 220px;
        min-height: 220px;
    }

    .modal-content {
        padding: 22px;
    }

    .modal-title {
        font-size: 23px;
    }
}

<footer>
    <div class="container footer-inner">
        <a href="index.php" class="brand">Food<span style="color:#ffad75">Fusion.</span></a>
        <p>Made with ♥ for food lovers. © 2026 FoodFusion.</p>
    </div>
</footer>


<div class="food-modal" id="foodModal" aria-hidden="true">
    <div class="modal-box" role="dialog" aria-modal="true"
         aria-labelledby="modalFoodName">

        <button type="button" class="modal-close" id="modalClose"
                aria-label="Close food details">&times;</button>

        <img src="" alt="" class="modal-image" id="modalImage">

        <div class="modal-content">
            <div class="modal-category" id="modalCategory"></div>

            <h2 class="modal-title" id="modalFoodName"></h2>

            <p class="modal-description" id="modalDescription"></p>

            <div class="modal-price" id="modalPrice"></div>

            <div class="quantity-row">
                <span>Quantity:</span>
                <button type="button" id="qtyMinus" aria-label="Decrease quantity">−</button>
                <span class="quantity-value" id="qtyValue">1</span>
                <button type="button" id="qtyPlus" aria-label="Increase quantity">+</button>
            </div>

            <button type="button" class="modal-add" id="modalAdd">
                Add to Cart
            </button>
        </div>
    </div>
</div>
<script>
const search = document.getElementById('foodSearch');
const cards = [...document.querySelectorAll('.food-card')];
const emptyMessage = document.getElementById('emptyMessage');
const toast = document.getElementById('toast');
let toastTimer;

function applySearch() {
    const term = search.value.toLowerCase().trim();
    let shown = 0;

    cards.forEach(card => {
        const visible = card.dataset.name.includes(term);
        card.style.display = visible ? '' : 'none';
        if (visible) shown++;
    });

    emptyMessage.style.display = shown ? 'none' : 'block';
}

search.addEventListener('input', applySearch);

function showToast(message) {
    toast.textContent = message;
    toast.style.display = 'block';
    clearTimeout(toastTimer);
    toastTimer = setTimeout(() => toast.style.display = 'none', 2600);
}

document.querySelectorAll('.add-btn').forEach(button => {
    button.addEventListener('click', async () => {
        const card = button.closest('.food-card');
        const foodName = card.dataset.name;

        button.disabled = true;
        button.textContent = 'Adding...';

        try {
            const response = await fetch('add_to_cart.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded'
                },
                body: new URLSearchParams({ food_name: foodName })
            });

            const data = await response.json();

            if (data.success) {
                document.getElementById('cartCount').textContent = data.count;
                showToast(data.message);
            } else {
                showToast(data.message || 'Unable to add this item.');
            }
        } catch (error) {
            showToast('Something went wrong. Please try again.');
        } finally {
            button.disabled = false;
            button.textContent = '+ Add';
        }
    });
});

const foodModal = document.getElementById('foodModal');
const modalImage = document.getElementById('modalImage');
const modalFoodName = document.getElementById('modalFoodName');
const modalDescription = document.getElementById('modalDescription');
const modalPrice = document.getElementById('modalPrice');
const modalCategory = document.getElementById('modalCategory');
const qtyValue = document.getElementById('qtyValue');
const modalAdd = document.getElementById('modalAdd');

let selectedFood = null;
let selectedQuantity = 1;

function openFoodDetails(card) {
    selectedFood = card;
    selectedQuantity = 1;

    modalFoodName.textContent = card.dataset.foodName;
    modalDescription.textContent = card.dataset.description;
    modalCategory.textContent = card.dataset.category;
    modalPrice.textContent = '₹' + Number(card.dataset.price).toFixed(2);
    modalImage.src = card.dataset.image;
    modalImage.alt = card.dataset.foodName;
    qtyValue.textContent = selectedQuantity;

    foodModal.classList.add('show');
    foodModal.setAttribute('aria-hidden', 'false');
    document.body.style.overflow = 'hidden';
}

function closeFoodDetails() {
    foodModal.classList.remove('show');
    foodModal.setAttribute('aria-hidden', 'true');
    document.body.style.overflow = '';
    selectedFood = null;
}


const foodGrid = document.getElementById('foodGrid');

foodGrid.addEventListener('click', function(event) {
    const card = event.target.closest('.food-card');

    if (!card) return;

    // Add button ko click karne par popup nahi kholna
    if (event.target.closest('.add-btn')) return;

    alert('Food card clicked!');
    openFoodDetails(card);
});
document.getElementById('modalClose').addEventListener('click', closeFoodDetails);

foodModal.addEventListener('click', event => {
    if (event.target === foodModal) closeFoodDetails();
});

document.addEventListener('keydown', event => {
    if (event.key === 'Escape' && foodModal.classList.contains('show')) {
        closeFoodDetails();
    }
});

document.getElementById('qtyMinus').addEventListener('click', () => {
    if (selectedQuantity > 1) {
        selectedQuantity--;
        qtyValue.textContent = selectedQuantity;
    }
});

document.getElementById('qtyPlus').addEventListener('click', () => {
    if (selectedQuantity < 20) {
        selectedQuantity++;
        qtyValue.textContent = selectedQuantity;
    }
});

modalAdd.addEventListener('click', async () => {
    if (!selectedFood) return;

    const foodName = selectedFood.dataset.name;
    const quantity = selectedQuantity;

    modalAdd.disabled = true;
    modalAdd.textContent = 'Adding...';

    try {
        for (let i = 0; i < quantity; i++) {
            const response = await fetch('add_to_cart.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded'
                },
                body: new URLSearchParams({ food_name: foodName })
            });

            const data = await response.json();

            if (!response.ok || !data.success) {
                throw new Error(data.message || 'Could not add item');
            }

            document.getElementById('cartCount').textContent = data.count;
        }

        showToast(quantity + ' item(s) added to cart!');
        closeFoodDetails();

    } catch (error) {
        showToast(error.message || 'Please try again.');
    } finally {
        modalAdd.disabled = false;
        modalAdd.textContent = 'Add to Cart';
    }
});

applySearch();
</script>
</body>
</html>