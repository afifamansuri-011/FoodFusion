

<?php
session_start();

require_once 'db.php';

$isLoggedIn = isset($_SESSION['user_id']);
$userName = $_SESSION['user_name'] ?? '';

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

$cartCount = 0;



$categoryLabels = [
    'simple'   => 'Simple Food',
    'cloud'    => 'Gujarati Farsan & Snacks',
    'healthy'  => 'Healthy Food',
    'fastfood' => 'Fast Food',
    'fasting'  => 'Fasting Food',
    'diabetic' => 'Diabetic-Friendly',
    'drinks'   => 'Drinks'
];



$categoryEmojis = [
    'simple'   => '🍛',
    'cloud'    => '👨‍🍳',
    'healthy'  => '🥗',
    'fastfood' => '🍔',
    'fasting'  => '🌿',
    'diabetic' => '🥦',
    'drinks'   => '🥤'
];



$categoryImages = [
    'simple'   => 'https://images.unsplash.com/photo-1546833999-b9f581a1996d?auto=format&fit=crop&w=800&q=80',
    'cloud'    => 'https://images.unsplash.com/photo-1473093295043-cdd812d0e601?auto=format&fit=crop&w=800&q=80',
    'healthy'  => 'https://images.unsplash.com/photo-1512621776951-a57141f2eefd?auto=format&fit=crop&w=800&q=80',
    'fastfood' => 'https://images.unsplash.com/photo-1568901346375-23c9450c58cd?auto=format&fit=crop&w=800&q=80',
    'fasting'  => 'https://images.unsplash.com/photo-1547592180-85f173990554?auto=format&fit=crop&w=800&q=80',
    'diabetic' => 'https://images.unsplash.com/photo-1512621776951-a57141f2eefd?auto=format&fit=crop&w=800&q=80',
    'drinks'   => 'images/mango_juice.jpg'
];

?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>FoodFusion | Good Food, Happy Life</title>
<style>
@import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700;800&display=swap');

:root{
 --orange:#e96f32;--dark:#30221c;--cream:#fff9f3;
 --muted:#83756c;--green:#536b43;--line:#f0e6dc;
}
*{margin:0;padding:0;box-sizing:border-box}
html{scroll-behavior:smooth}
body{font-family:'DM Sans',Arial,sans-serif;color:var(--dark);background:#fff}
a{text-decoration:none;color:inherit}
button,input{font:inherit}
button{cursor:pointer}
.container{width:min(1180px,92%);margin:auto}
.topbar{background:#34231b;color:#fff3e8;text-align:center;padding:10px;font-size:12px;letter-spacing:.5px}
.topbar span{color:#ffb37e;font-weight:800}
header{background:#fff;position:sticky;top:0;z-index:50;border-bottom:1px solid var(--line)}
.nav{min-height:78px;display:flex;align-items:center;justify-content:space-between;gap:24px}
.brand{font-size:27px;font-weight:800;letter-spacing:-1.5px}
.brand span{color:var(--orange)}
.navlinks{display:flex;align-items:center;gap:27px;font-size:13px;font-weight:700}
.navlinks a:hover{color:var(--orange)}
.navright{display:flex;align-items:center;gap:10px}
.navbtn{border:1px solid var(--line);border-radius:30px;padding:11px 16px;font-size:12px;font-weight:700;background:white}
.navbtn.primary{background:var(--orange);color:white;border-color:var(--orange)}
.cart-count{display:inline-grid;place-items:center;background:#fff0e5;color:#b94c17;width:21px;height:21px;border-radius:50%;margin-left:4px}
.menu-toggle{display:none;background:none;border:0;font-size:25px}
.hero{background:var(--cream);padding:48px 0 58px;overflow:hidden}
.hero-grid{display:grid;grid-template-columns:1fr 1fr;gap:42px;align-items:center}
.eyebrow{display:inline-flex;align-items:center;gap:8px;color:var(--green);background:#edf2e8;border-radius:30px;padding:9px 14px;font-size:11px;font-weight:800;letter-spacing:1px;text-transform:uppercase}
.hero h1{font-family:'Playfair Display',Georgia,serif;font-size:clamp(43px,5.3vw,70px);line-height:1.08;letter-spacing:-1.8px;margin:23px 0 18px}
.hero h1 em{color:var(--orange);font-style:normal}
.hero p{max-width:490px;color:var(--muted);font-size:15px;line-height:1.9}
.hero-actions{display:flex;align-items:center;gap:13px;flex-wrap:wrap;margin-top:27px}
.btn{display:inline-flex;align-items:center;justify-content:center;gap:9px;padding:14px 21px;border-radius:9px;font-size:13px;font-weight:800;border:1px solid transparent;transition:.2s}
.btn-orange{background:var(--orange);color:white}
.btn-orange:hover{background:#ce5820;transform:translateY(-2px)}
.btn-light{background:white;border-color:var(--line)}
.btn-light:hover{border-color:var(--orange)}
.hero-note{display:flex;align-items:center;gap:12px;margin-top:31px;color:var(--muted);font-size:12px}
.avatars{display:flex}
.avatars span{width:29px;height:29px;border:2px solid var(--cream);border-radius:50%;display:grid;place-items:center;background:#f3d6c0;margin-left:-6px;font-size:13px}
.avatars span:first-child{margin-left:0}
.hero-visual{position:relative;min-height:440px;display:flex;align-items:center;justify-content:center}
.hero-photo{width:100%;height:425px;object-fit:cover;border-radius:48% 48% 20px 20px;box-shadow:0 25px 60px #6d3c2420}
.floating-card{position:absolute;background:white;border-radius:15px;padding:14px 17px;box-shadow:0 12px 40px #3b241a1a}
.float-top{top:45px;left:-20px}
.float-bottom{right:-12px;bottom:37px}
.float-title{font-size:12px;font-weight:800}
.float-sub{font-size:11px;color:var(--muted);margin-top:4px}
.stars{color:#e8a42e;font-size:12px}
.section{padding:76px 0}
.section-head{display:flex;justify-content:space-between;align-items:end;gap:20px;margin-bottom:29px}
.kicker{color:var(--orange);font-size:11px;font-weight:800;letter-spacing:2px;text-transform:uppercase;margin-bottom:10px}
.section h2{font-family:'Playfair Display',Georgia,serif;font-size:clamp(30px,4vw,43px);letter-spacing:-.7px}
.section-desc{color:var(--muted);font-size:13px;line-height:1.8;margin-top:9px}
.text-link{font-size:13px;font-weight:800;color:var(--orange);white-space:nowrap}
.categories{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(130px,1fr));
    gap:15px;
}
.category{border:1px solid var(--line);border-radius:15px;padding:23px 10px;text-align:center;transition:.25s;background:#fff}
.category:hover,.category.active{background:#fff3e9;border-color:#f4b38e;transform:translateY(-4px)}
.category .emoji{font-size:34px;display:block;margin-bottom:14px}
.category h3{font-size:12px;line-height:1.5}
.category p{font-size:10px;color:var(--muted);margin-top:6px}
.food-section{background:#fffaf5}
.filters{display:flex;gap:8px;flex-wrap:wrap;margin-bottom:25px}
.filter{background:white;border:1px solid var(--line);border-radius:30px;padding:10px 15px;font-size:12px;font-weight:700;color:#67564b}
.filter.active,.filter:hover{background:var(--dark);color:white;border-color:var(--dark)}
.searchbox{display:flex;align-items:center;gap:10px;border:1px solid var(--line);background:white;border-radius:10px;padding:0 14px;width:min(300px,100%)}
.searchbox input{width:100%;border:0;outline:none;padding:13px 0;font-size:12px}
.food-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:23px}
.food-card{background:white;border:1px solid #f1e7de;border-radius:17px;overflow:hidden;transition:.25s}
.food-card:hover{transform:translateY(-5px);box-shadow:0 15px 35px #42281912}
.food-img-wrap{height:215px;position:relative;overflow:hidden;background:#f6e9dd}
.food-img{width:100%;height:100%;object-fit:cover;transition:transform .4s}
.food-card:hover .food-img{transform:scale(1.05)}
.heart{
    position:absolute;
    top:12px;
    right:12px;
    background:white;
    border:0;
    border-radius:50%;
    width:34px;
    height:34px;
    font-size:20px;
    color:#30221c;
    cursor:pointer;
    transition:0.2s;
}

.heart.active{
    color:#e63946;
    background:#fff0f1;
    transform:scale(1.12);
}
.heart{position:absolute;top:12px;right:12px;background:white;border:0;border-radius:50%;width:34px;height:34px;font-size:17px}
.food-info{padding:18px}
.food-meta{display:flex;justify-content:space-between;gap:10px;align-items:center;font-size:11px;color:var(--muted)}
.rating{color:#bf8215;font-weight:800}
.food-info h3{font-size:17px;margin:11px 0 7px}
.food-info p{font-size:12px;line-height:1.7;color:var(--muted);min-height:40px}
.food-bottom{display:flex;align-items:center;justify-content:space-between;margin-top:17px}
.price{font-size:20px;font-weight:800}
.price small{font-size:11px;color:var(--muted);font-weight:500}
.add-btn{background:var(--orange);color:white;border:0;border-radius:8px;padding:11px 13px;font-size:12px;font-weight:800}
.add-btn:hover{background:#c9561b}
.empty{display:none;text-align:center;padding:40px;color:var(--muted);grid-column:1/-1}
.promo{padding:0 0 75px}
.promo-box{background:#34452e;border-radius:23px;overflow:hidden;display:grid;grid-template-columns:1.1fr .9fr;color:white;min-height:310px}
.promo-copy{padding:43px;align-self:center}
.promo-copy .kicker{color:#f5b77e}
.promo-copy h2{font-family:'Playfair Display',Georgia,serif;font-size:clamp(30px,4vw,44px);line-height:1.2}
.promo-copy p{font-size:13px;color:#e0e7dc;line-height:1.8;margin:15px 0 23px}
.promo-image{width:100%;height:100%;min-height:280px;object-fit:cover}
.features{display:grid;grid-template-columns:repeat(3,1fr);gap:25px;margin-top:35px}
.feature{display:flex;gap:14px;align-items:flex-start}
.feature-icon{width:48px;height:48px;flex-shrink:0;border-radius:13px;background:#fff0e5;display:grid;place-items:center;font-size:23px}
.feature h3{font-size:14px;margin:4px 0 7px}
.feature p{font-size:12px;color:var(--muted);line-height:1.8}
footer{background:#30221c;color:white;padding:49px 0 20px}
.footer-grid{display:grid;grid-template-columns:1.5fr 1fr 1fr 1fr;gap:35px;padding-bottom:35px}
footer .brand{display:inline-block;margin-bottom:16px}
footer p{font-size:12px;line-height:1.9;color:#d1c2b7;max-width:300px}
footer h3{font-size:13px;margin-bottom:17px}
.footer-links{display:grid;gap:12px;font-size:12px;color:#d1c2b7}
.footer-links a:hover{color:#ffb37e}
.copyright{border-top:1px solid #59473c;padding-top:19px;display:flex;justify-content:space-between;gap:15px;font-size:11px;color:#c6b5a9}
.toast{position:fixed;bottom:25px;right:25px;z-index:100;background:#30221c;color:white;padding:15px 20px;border-radius:12px;box-shadow:0 10px 35px #0002;font-size:13px;display:none}
@media(max-width:900px){
 .navlinks{gap:14px}.navbtn{padding:10px 12px}
 .categories{grid-template-columns:repeat(3,1fr)}
 .hero-grid{gap:25px}.hero-visual{min-height:350px}.hero-photo{height:350px}
 .food-grid{grid-template-columns:repeat(2,1fr)}
 .footer-grid{grid-template-columns:repeat(2,1fr)}
}
@media(max-width:650px){
 .topbar{font-size:10px}.nav{min-height:68px;flex-wrap:wrap}
 .menu-toggle{display:block}
 .navlinks{display:none;order:3;width:100%;padding:10px 0 17px;flex-direction:column;align-items:flex-start}
 .navlinks.open{display:flex}
 .navright{gap:6px}.navbtn{font-size:10px;padding:9px 10px}
 .brand{font-size:23px}
 .hero{padding:38px 0 45px}
 .hero-grid{grid-template-columns:1fr}
 .hero h1{font-size:48px}
 .hero-visual{min-height:300px;margin:8px 10px 0}
 .hero-photo{height:310px}
 .float-top{left:-10px;top:20px}.float-bottom{right:-10px;bottom:20px}
 .section{padding:55px 0}
 .section-head{align-items:flex-start;flex-direction:column}
 .categories{grid-template-columns:repeat(2,1fr);gap:10px}
 .category{padding:18px 8px}
 .food-grid{grid-template-columns:1fr;gap:17px}
 .food-img-wrap{height:235px}
 .searchbox{width:100%}
 .promo{padding-bottom:55px}
 .promo-box{grid-template-columns:1fr}
 .promo-copy{padding:30px 24px}
 .promo-image{min-height:210px;max-height:240px}
 .features{grid-template-columns:1fr;gap:22px}
 .footer-grid{grid-template-columns:1fr 1fr;gap:28px 18px}
 .copyright{flex-direction:column}
}
</style>
</head>
<body>

<div class="topbar">GOOD FOOD, GOOD MOOD — <span>10% OFF</span> YOUR FIRST ORDER</div>

<header>
 <div class="container nav">
  <a href="index.php" class="brand">Food<span>Fusion.</span></a>
  <button class="menu-toggle" id="menuToggle" aria-label="Open menu">☰</button>
  <nav class="navlinks" id="navLinks">
   <a href="index.php">Home</a>
   <a href="#categories">Categories</a>
   <a href="#menu">Our Menu</a>
   <a href="#about">About Us</a>
  </nav>
  <div class="navright">
    <?php if ($isLoggedIn): ?>
        <a class="navbtn" href="index.php">
            Hi, <?= htmlspecialchars($userName) ?>
        </a>
        <a class="navbtn" href="my_orders.php">📦 My Orders</a>
		<a class="navbtn" href="favourites.php">❤️ Favourites</a>
    <?php else: ?>
        <a class="navbtn" href="login.php">Login</a>
        <a class="navbtn primary" href="register.php">Join Us</a>
    <?php endif; ?>

    <a class="navbtn" href="cart.php">🛒 Cart <span class="cart-count" id="cartCount"><?= $cartCount ?></span></a>
  </div>
 </div>
</header>

<main>
<section class="hero">
 <div class="container hero-grid">
  <div>
   <span class="eyebrow">✦ YOUR DAILY DOSE OF DELICIOUS</span>
   <h1>Good food.<br>Good mood.<br><em>Great living.</em></h1>
   <p>From comforting everyday meals to exciting cloud kitchen favourites, discover food that fits your taste, your lifestyle and your cravings.</p>
   <div class="hero-actions">
    <a href="#menu" class="btn btn-orange">Explore Our Menu ↗</a>
    <a href="#categories" class="btn btn-light">Discover Categories</a>
   </div>
   <div class="hero-note">
    <div class="avatars"><span>🍕</span><span>🥗</span><span>🍜</span></div>
    <span><strong>One place, many flavours.</strong><br>Something delicious for everyone.</span>
   </div>
  </div>
  <div class="hero-visual">
   <img class="hero-photo" src="https://images.unsplash.com/photo-1547592180-85f173990554?auto=format&fit=crop&w=1000&q=85" alt="Fresh and colourful food">
   <div class="floating-card float-top">
    <div class="float-title">Freshly made ✨</div>
    <div class="float-sub">Flavour in every bite</div>
   </div>
   <div class="floating-card float-bottom">
    <div class="stars">★★★★★</div>
    <div class="float-title">Made for your cravings</div>
    <div class="float-sub">Find your new favourite</div>
   </div>
  </div>
 </div>
</section>

<section class="section" id="categories">
 <div class="container">
  <div class="section-head">
   <div><div class="kicker">EXPLORE YOUR TASTE</div><h2>What are you craving?</h2><p class="section-desc">A delicious choice for every mood and every moment.</p></div>
   <a href="#menu" class="text-link">Explore all food ↗</a>
  </div>
  <div class="categories">
   <a href="#menu" class="category active" data-category="all"><span class="emoji">🍽️</span><h3>All Food</h3><p>Something for everyone</p></a>
   <a href="#menu" class="category" data-category="simple"><span class="emoji">🍛</span><h3>Simple Food</h3><p>Everyday comfort</p></a>
   <a href="#menu" class="category" data-category="fastfood">
    <span class="emoji">🍔</span>
    <h3>Fast Food</h3>
    <p>Burgers, pizza & more</p>
</a>
   <a href="#menu" class="category" data-category="healthy"><span class="emoji">🥗</span><h3>Healthy Food</h3><p>Feel-good meals</p></a>
   <a href="#menu" class="category" data-category="diabetic"><span class="emoji">🥦</span><h3>Diabetic-Friendly</h3><p>Mindful choices</p></a>
   <a href="#menu" class="category" data-category="fasting"><span class="emoji">🌿</span><h3>Fasting Food</h3><p>Fasting favourites</p></a>
  </div>
 </div>
</section>

<section class="section food-section" id="menu">
 <div class="container">
  <div class="section-head">
   <div><div class="kicker">HANDPICKED FOR YOU</div><h2>Popular right now</h2><p class="section-desc">Tasty picks to make your day a little more delicious.</p></div>
   <label class="searchbox">⌕ <input type="search" id="foodSearch" placeholder="Search your favourite food..."></label>
  </div>
  <div class="filters">
   <button class="filter active" data-filter="all">All Items</button>
   <button class="filter" data-filter="simple">Simple Food</button>
   <button class="filter" data-filter="cloud">Gujarati Farsan & Snacks</button>
   <button class="filter" data-filter="healthy">Healthy</button>
   <button class="filter" data-filter="diabetic">Diabetic-Friendly</button>
   <button class="filter" data-filter="fasting">Fasting</button>
   <button class="filter" data-filter="fastfood">Fast Food</button>
   <button class="filter" data-filter="drinks">🥤 Drinks</button>
  </div>

  
<div class="food-grid" id="foodGrid">

<?php foreach ($foods as $food): ?>
    <?php
        $category = strtolower($food['category'] ?? 'simple');
        $foodName = $food['name'] ?? 'Food Item';
        $description = $food['description'] ?? '';
        $price = (float)($food['price'] ?? 0);

        $categoryLabel = $categoryLabels[$category] ?? 'Food';
        $emoji = $categoryEmojis[$category] ?? '🍽️';

        $image = trim($food['image_url'] ?? '');

        if ($image === '') {
            $image = $categoryImages[$category] ?? $categoryImages['simple'];
        }

        if ($description === '') {
            $description = 'A delicious choice from FoodFusion.';
        }
    ?>

    <article
        class="food-card"
        data-category="<?= htmlspecialchars($category, ENT_QUOTES, 'UTF-8') ?>"
        data-name="<?= htmlspecialchars(strtolower($foodName), ENT_QUOTES, 'UTF-8') ?>"
    >
        <div class="food-img-wrap">
            <img
                class="food-img"
                src="<?= htmlspecialchars($image, ENT_QUOTES, 'UTF-8') ?>"
                alt="<?= htmlspecialchars($foodName, ENT_QUOTES, 'UTF-8') ?>"
                loading="lazy"
            >

            <span class="food-tag">FRESH PICK</span>

            <button class="heart" type="button" aria-label="Favourite">♡</button>
        </div>

        <div class="food-info">
            <div class="food-meta">
                <span>
                    <?= htmlspecialchars($emoji) ?>
                    <?= htmlspecialchars($categoryLabel) ?>
                </span>
                <span class="rating">FoodFusion</span>
            </div>

            <h3><?= htmlspecialchars($foodName, ENT_QUOTES, 'UTF-8') ?></h3>

            <p><?= htmlspecialchars($description, ENT_QUOTES, 'UTF-8') ?></p>

            <div class="food-bottom">
                <div class="price">
                    ₹<?= number_format($price, 2) ?>
                    <small>/ item</small>
                </div>

                <button class="add-btn" type="button">+ Add</button>
            </div>
        </div>
    </article>

<?php endforeach; ?>

</div>
  <div class="empty" id="emptyMessage">No matching food found. Try another search. 😊</div>
 </div>
</section>

<section class="promo">
 <div class="container">
  <div class="promo-box">
   <div class="promo-copy"><div class="kicker">YOUR NEXT FAVOURITE MEAL</div><h2>Big cravings.<br>Beautiful flavours.</h2><p>Explore everyday comfort food and special dishes made for every kind of food lover.</p><a href="#menu" class="btn btn-orange">Find Your Favourite ↗</a></div>
   <img class="promo-image" src="https://images.unsplash.com/photo-1547592180-85f173990554?auto=format&fit=crop&w=1000&q=80" alt="Colourful fresh meal">
  </div>
 </div>
</section>

<section class="section" id="about">
 <div class="container">
  <div class="kicker">WHY FOODFUSION?</div><h2>More than just a meal.</h2>
  <p class="section-desc">We bring different food choices together, all in one place.</p>
  <div class="features">
   <div class="feature"><div class="feature-icon">🍲</div><div><h3>Something for Everyone</h3><p>Everyday meals, fast food, fasting favourites and more.</p></div></div>
   <div class="feature"><div class="feature-icon">👩‍🍳</div><div><h3>Discover Local Kitchens</h3><p>Explore special dishes and unique cloud kitchen menus.</p></div></div>
   <div class="feature"><div class="feature-icon">💚</div><div><h3>More Food Choices</h3><p>Browse different food styles to find options that suit you.</p></div></div>
  </div>
 </div>
</section>
</main>

<footer>
 <div class="container">
  <div class="footer-grid">
   <div><a href="index.php" class="brand">Food<span style="color:#ffad75">Fusion.</span></a><p>Bringing everyday comfort food and exciting new flavours together, one meal at a time.</p></div>
   <div><h3>Explore</h3><div class="footer-links"><a href="#categories">Food Categories</a><a href="#menu">Popular Menu</a><a href="#about">About Us</a></div></div>
   <div><h3>Your Account</h3><div class="footer-links"><a href="login.php">Login</a><a href="register.php">Create Account</a><a href="#menu">Browse Food</a></div></div>
   <div><h3>Contact</h3><div class="footer-links"><a href="mailto:hello@foodfusion.example">Email Us</a><a href="#about">Our Story</a></div></div>
  </div>
  <div class="copyright"><span>© 2026 FoodFusion. All rights reserved.</span><span>Made with ♥ for food lovers.</span></div>
 </div>
</footer>
<div class="toast" id="toast" role="status"></div>

<script>
const menuToggle = document.getElementById('menuToggle');
const navLinks = document.getElementById('navLinks');
menuToggle.addEventListener('click', () => navLinks.classList.toggle('open'));

const cards = [...document.querySelectorAll('.food-card')];
// Favourite food functionality
const favouriteFoods = new Set(
    JSON.parse(localStorage.getItem('foodfusion_favourites') || '[]')
);

function updateFavouriteHearts() {
    cards.forEach(card => {
        const heart = card.querySelector('.heart');
        const foodName = card.dataset.name;

        if (!heart) return;

        const isFavourite = favouriteFoods.has(foodName);

        heart.classList.toggle('active', isFavourite);
        heart.textContent = isFavourite ? '♥' : '♡';
        heart.setAttribute('aria-pressed', isFavourite ? 'true' : 'false');
        heart.title = isFavourite ? 'Remove from favourites' : 'Add to favourites';
    });
}

cards.forEach(card => {
    const heart = card.querySelector('.heart');
    if (!heart) return;

    heart.addEventListener('click', () => {
        const foodName = card.dataset.name;

        if (favouriteFoods.has(foodName)) {
            favouriteFoods.delete(foodName);
        } else {
            favouriteFoods.add(foodName);
        }

        localStorage.setItem(
            'foodfusion_favourites',
            JSON.stringify([...favouriteFoods])
        );

        updateFavouriteHearts();

        showToast(
            favouriteFoods.has(foodName)
                ? 'Added to favourites ❤️'
                : 'Removed from favourites'
        );
    });
});

updateFavouriteHearts();
const filters = [...document.querySelectorAll('.filter')];
const categoryLinks = [...document.querySelectorAll('.category')];
const search = document.getElementById('foodSearch');
const emptyMessage = document.getElementById('emptyMessage');
let currentFilter = 'all';
let cartCount = 0;
let toastTimer;

function applyFilters() {
    const term = search.value.toLowerCase().trim();
    let shown = 0;

    cards.forEach(card => {
        const matchesCategory = currentFilter === 'all' || card.dataset.category === currentFilter;
        const matchesSearch = card.dataset.name.includes(term) ||
            card.innerText.toLowerCase().includes(term);
        const visible = matchesCategory && matchesSearch;
        card.style.display = visible ? '' : 'none';
        if (visible) shown++;
    });

    emptyMessage.style.display = shown ? 'none' : 'block';
}

filters.forEach(button => {
    button.addEventListener('click', () => {
        currentFilter = button.dataset.filter;
        filters.forEach(item => item.classList.toggle('active', item === button));
        categoryLinks.forEach(item => item.classList.toggle('active', item.dataset.category === currentFilter));
        applyFilters();
    });
});

categoryLinks.forEach(link => {
    link.addEventListener('click', () => {
        currentFilter = link.dataset.category;
        filters.forEach(item => item.classList.toggle('active', item.dataset.filter === currentFilter));
        categoryLinks.forEach(item => item.classList.toggle('active', item === link));
        applyFilters();
    });
});

search.addEventListener('input', applyFilters);

function showToast(message) {
    const toast = document.getElementById('toast');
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
                body: new URLSearchParams({
                    food_name: foodName
                })
            });

            const data = await response.json();

            if (data.success) {
                document.getElementById('cartCount').textContent = data.count;
                showToast(data.message);
            } else {
                showToast(data.message);
            }
        } catch (error) {
            showToast('Something went wrong. Please try again.');
        } finally {
            button.disabled = false;
            button.textContent = '+ Add';
        }
    });
});
</script>
</body>
</html>