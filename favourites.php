<?php
session_start();
require_once 'db.php';

$foods = [];
$sql = "SELECT id, name, description, category, price, image_url
        FROM foods
        WHERE is_available = 1
        ORDER BY id DESC";
$result = $conn->query($sql);

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $foods[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Favourites | FoodFusion</title>
<style>
@import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700;800&display=swap');

:root {
    --orange:#e96f32;
    --dark:#30221c;
    --cream:#fff9f3;
    --muted:#83756c;
    --line:#f0e6dc;
}
*{margin:0;padding:0;box-sizing:border-box}
body{font-family:'DM Sans',Arial,sans-serif;color:var(--dark);background:#fffaf5}
a{text-decoration:none;color:inherit}
.container{width:min(1180px,92%);margin:auto}
header{background:#fff;border-bottom:1px solid var(--line);padding:18px 0}
.nav{display:flex;justify-content:space-between;align-items:center;gap:15px}
.brand{font-size:27px;font-weight:800;letter-spacing:-1px}
.brand span{color:var(--orange)}
.navbtn{border:1px solid var(--line);border-radius:30px;padding:10px 15px;font-size:12px;font-weight:700}
main{padding:48px 0 75px;min-height:75vh}
.kicker{color:var(--orange);font-size:11px;font-weight:800;letter-spacing:2px;margin-bottom:10px}
h1{font:700 clamp(32px,4vw,46px) 'Playfair Display',Georgia,serif}
.subtitle{color:var(--muted);font-size:14px;line-height:1.8;margin:10px 0 28px}
.food-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:23px}
.food-card{background:#fff;border:1px solid var(--line);border-radius:17px;overflow:hidden;transition:.2s}
.food-card:hover{transform:translateY(-4px);box-shadow:0 12px 30px #42281912}
.food-img-wrap{height:215px;position:relative;background:#f6e9dd}
.food-img{width:100%;height:100%;object-fit:cover}
.heart{position:absolute;top:12px;right:12px;border:0;border-radius:50%;width:38px;height:38px;background:#fff0f1;color:#e63946;font-size:22px;cursor:pointer}
.food-info{padding:18px}
.food-info h3{font-size:17px;margin-bottom:8px}
.food-info p{font-size:12px;line-height:1.7;color:var(--muted);min-height:40px}
.meta{font-size:11px;color:var(--muted);margin-bottom:8px;text-transform:capitalize}
.food-bottom{display:flex;align-items:center;justify-content:space-between;gap:10px;margin-top:17px}
.price{font-size:19px;font-weight:800}
.remove-btn{border:0;border-radius:8px;background:#fff0e5;color:#b94c17;padding:10px 12px;font-size:11px;font-weight:800;cursor:pointer}
.empty{display:none;background:#fff;border:1px solid var(--line);border-radius:16px;padding:40px 20px;text-align:center}
.empty .emoji{font-size:45px;margin-bottom:12px}
.empty h2{font:700 25px 'Playfair Display',Georgia,serif;margin-bottom:8px}
.empty p{color:var(--muted);font-size:13px;margin-bottom:20px}
.btn{display:inline-block;background:var(--orange);color:white;border-radius:9px;padding:12px 18px;font-size:12px;font-weight:800}
.toast{position:fixed;bottom:24px;right:24px;background:var(--dark);color:#fff;padding:13px 18px;border-radius:10px;display:none;font-size:13px}
footer{background:var(--dark);color:#d1c2b7;text-align:center;padding:23px;font-size:11px}
@media(max-width:800px){.food-grid{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:550px){main{padding-top:32px}.food-grid{grid-template-columns:1fr}.food-img-wrap{height:235px}.brand{font-size:23px}}
</style>
</head>
<body>

<header>
    <div class="container nav">
        <a href="index.php" class="brand">Food<span>Fusion.</span></a>
        <a href="index.php#menu" class="navbtn">← Browse Food</a>
    </div>
</header>

<main class="container">
    <div class="kicker">SAVED WITH LOVE ❤️</div>
    <h1>My Favourites</h1>
    <p class="subtitle">Your favourite flavours, all in one place.</p>

    <div class="food-grid" id="foodGrid">
    <?php foreach ($foods as $food): ?>
        <?php
            $foodName = (string)$food['name'];
            $description = $food['description'] ?: 'A delicious choice from FoodFusion.';
            $image = trim((string)($food['image_url'] ?? ''));
            if ($image === '') {
                $image = 'images/mango_juice.jpg';
            }
        ?>
        <article class="food-card"
            data-name="<?= htmlspecialchars(strtolower($foodName), ENT_QUOTES, 'UTF-8') ?>">
            <div class="food-img-wrap">
                <img class="food-img"
                    src="<?= htmlspecialchars($image, ENT_QUOTES, 'UTF-8') ?>"
                    alt="<?= htmlspecialchars($foodName, ENT_QUOTES, 'UTF-8') ?>"
                    loading="lazy">
                <button class="heart" type="button" aria-label="Remove from favourites">♥</button>
            </div>
            <div class="food-info">
                <div class="meta"><?= htmlspecialchars($food['category']) ?></div>
                <h3><?= htmlspecialchars($foodName) ?></h3>
                <p><?= htmlspecialchars($description) ?></p>
                <div class="food-bottom">
                    <div class="price">₹<?= number_format((float)$food['price'], 2) ?></div>
                    <button class="remove-btn" type="button">Remove ♥</button>
                </div>
            </div>
        </article>
    <?php endforeach; ?>
    </div>

    <div class="empty" id="emptyMessage">
        <div class="emoji">🤍</div>
        <h2>No favourites yet!</h2>
        <p>Tap the heart on any food item to save it here.</p>
        <a class="btn" href="index.php#menu">Explore Food</a>
    </div>
</main>

<footer>© 2026 FoodFusion. Made with ♥ for food lovers.</footer>
<div class="toast" id="toast" role="status"></div>

<script>
const storageKey = 'foodfusion_favourites';
const grid = document.getElementById('foodGrid');
const emptyMessage = document.getElementById('emptyMessage');
const toast = document.getElementById('toast');
let favourites = new Set();

try {
    const saved = JSON.parse(localStorage.getItem(storageKey) || '[]');
    if (Array.isArray(saved)) {
        favourites = new Set(saved.map(name => String(name).toLowerCase()));
    }
} catch (error) {
    favourites = new Set();
}

function showToast(message) {
    toast.textContent = message;
    toast.style.display = 'block';
    setTimeout(() => {
        toast.style.display = 'none';
    }, 2200);
}

function saveFavourites() {
    localStorage.setItem(storageKey, JSON.stringify([...favourites]));
}

function renderFavourites() {
    let visibleCount = 0;

    grid.querySelectorAll('.food-card').forEach(card => {
        const name = card.dataset.name;
        const isFavourite = favourites.has(name);

        card.style.display = isFavourite ? '' : 'none';
        if (isFavourite) visibleCount++;

        const heart = card.querySelector('.heart');
        if (heart) {
            heart.textContent = isFavourite ? '♥' : '♡';
            heart.setAttribute('aria-pressed', isFavourite ? 'true' : 'false');
        }
    });

    emptyMessage.style.display = visibleCount === 0 ? 'block' : 'none';
}

function removeFavourite(card) {
    const name = card.dataset.name;
    favourites.delete(name);
    saveFavourites();
    renderFavourites();
    showToast('Removed from favourites');
}

grid.querySelectorAll('.food-card').forEach(card => {
    card.querySelector('.heart').addEventListener('click', () => {
        removeFavourite(card);
    });

    card.querySelector('.remove-btn').addEventListener('click', () => {
        removeFavourite(card);
    });
});

renderFavourites();
</script>
</body>
</html>