<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agri Marketplace & eCommerce Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <header class="navbar">
        <div class="logo">Agri Marketplace & eCommerce</div>
        <div class="search-bar-container">
            <select class="all-categories">
                <option>All Categories</option>
            </select>
            <input type="text" class="search-bar" placeholder="Search product here">
            <button class="search-btn"><i class="fas fa-search"></i></button>
        </div>
        <ul class="navbar-links">
            <li><a href="#" class="nav-link">My Cart</a></li>
            <li class="user-profile">
                <a href="#" class="nav-link user-link">
                    <img src="user-icon.png" alt="User Profile" class="profile-icon">
                    Lea Mae Lajera <i class="fas fa-chevron-down"></i>
                </a>
            </li>
            <li><a href="#" class="nav-link nav-help">Help</a></li>
        </ul>
    </header>

    <main class="dashboard-container">
        <aside class="sidebar">
            <section class="shop-by-categories">
                <h3>SHOP BY CATEGORIES</h3>
                <ul>
                    <li><a href="#">Fresh Produce <i class="fas fa-chevron-down"></i></a></li>
                    <li><a href="#">Home Gardening <i class="fas fa-chevron-down"></i></a></li>
                    <li><a href="#">Organic & Natural Products <i class="fas fa-chevron-down"></i></a></li>
                    <li><a href="#">Weekly Subscription Boxes <i class="fas fa-chevron-down"></i></a></li>
                    <li><a href="#">Marketplace (Buy & Sell) <i class="fas fa-chevron-down"></i></a></li>
                </ul>
            </section>
            <hr>
            <section class="our-services">
                <h3>OUR SERVICES</h3>
                <ul>
                    <li>
                        <h4>Free Shipping</h4>
                        <p>For all order over ₱ 1,000 within the City</p>
                    </li>
                    <li>
                        <h4>Cash on Delivery</h4>
                        <p>Pay only when the product arrives</p>
                    </li>
                    <li>
                        <h4>Online Payment</h4>
                        <p>Pay online before deliver</p>
                    </li>
                    <li>
                        <h4>24/7 Support</h4>
                        <p>Assure for support</p>
                    </li>
                    <li>
                        <h4>Weekly Subscription Boxes</h4>
                        <p>Fresh produce delivered to your home every week.</p>
                    </li>
                </ul>
            </section>
        </aside>

        <section class="main-content">
            <div class="tabs">
                <a href="#" class="tab active">Featured</a>
                <a href="#" class="tab">Latest</a>
                <a href="#" class="tab">Bestsellers</a>
            </div>

            <div class="product-row">
                <div class="product-card">
                    <img src="../appleBg.png" alt="Apple" class="product-img">
                    <p class="product-name">Apple</p>
                    <button class="add-to-cart-btn"><i class="fas fa-shopping-cart"></i> Add to cart</button>
                </div>
                <div class="product-card">
                    <img src="../orangeBg.png" alt="Orange" class="product-img">
                    <p class="product-name">Orange</p>
                    <button class="add-to-cart-btn"><i class="fas fa-shopping-cart"></i> Add to cart</button>
                </div>
                <div class="product-card">
                    <img src="../avocadoBg.png" alt="Avocado" class="product-img">
                    <p class="product-name">Avocado</p>
                    <button class="add-to-cart-btn"><i class="fas fa-shopping-cart"></i> Add to cart</button>
                </div>
                <div class="product-card">
                    <img src="../eggBg.png" alt="Egg" class="product-img">
                    <p class="product-name">Egg</p>
                    <button class="add-to-cart-btn"><i class="fas fa-shopping-cart"></i> Add to cart</button>
                </div>
                <div class="product-card">
                    <img src="../cornBg.png" alt="Corn" class="product-img">
                    <p class="product-name">Corn</p>
                    <button class="add-to-cart-btn"><i class="fas fa-shopping-cart"></i> Add to cart</button>
                </div>
            </div>

            <div class="product-row">
                <div class="product-card">
                    <img src="../appleSeedBg.png" alt="Apple Seed" class="product-img">
                    <p class="product-name">Apple Seed</p>
                    <button class="add-to-cart-btn"><i class="fas fa-shopping-cart"></i> Add to cart</button>
                </div>
                <div class="product-card">
                    <img src="../honeyBg.png" alt="Honey" class="product-img">
                    <p class="product-name">Honey</p>
                    <button class="add-to-cart-btn"><i class="fas fa-shopping-cart"></i> Add to cart</button>
                </div>
                <div class="product-card">
                    <img src="../pumpkinSeedBg.png" alt="Pumpkin Seed" class="product-img">
                    <p class="product-name">Pumpkin Seed</p>
                    <button class="add-to-cart-btn"><i class="fas fa-shopping-cart"></i> Add to cart</button>
                </div>
                <div class="product-card">
                    <img src="../lemonBg.png" alt="Lemon" class="product-img">
                    <p class="product-name">Lemon</p>
                    <button class="add-to-cart-btn"><i class="fas fa-shopping-cart"></i> Add to cart</button>
                </div>
                <div class="product-card">
                    <img src="../cornBg.png" alt="Corn" class="product-img">
                    <p class="product-name">Corn</p>
                    <button class="add-to-cart-btn"><i class="fas fa-shopping-cart"></i> Add to cart</button>
                </div>
            </div>

            <div class="product-row">
                <div class="product-card">
                    <img src="../turmericPowderBg.png" alt="Turmeric Powder" class="product-img">
                    <p class="product-name">Turmeric Powder</p>
                    <button class="add-to-cart-btn"><i class="fas fa-shopping-cart"></i> Add to cart</button>
                </div>
                <div class="product-card">
                    <img src="../sunflowerSeedBg.png" alt="Sunflower Seed" class="product-img">
                    <p class="product-name">Sunflower Seed</p>
                    <button class="add-to-cart-btn"><i class="fas fa-shopping-cart"></i> Add to cart</button>
                </div>
                <div class="product-card">
                    <img src="../avocadoBg.png" alt="Avocado" class="product-img">
                    <p class="product-name">Avocado</p>
                    <button class="add-to-cart-btn"><i class="fas fa-shopping-cart"></i> Add to cart</button>
                </div>
                <div class="product-card">
                    <img src="../eggBg.png" alt="Egg" class="product-img">
                    <p class="product-name">Egg</p>
                    <button class="add-to-cart-btn"><i class="fas fa-shopping-cart"></i> Add to cart</button>
                </div>
                <div class="product-card">
                    <img src="../cornBg.png" alt="Corn" class="product-img">
                    <p class="product-name">Corn</p>
                    <button class="add-to-cart-btn"><i class="fas fa-shopping-cart"></i> Add to cart</button>
                </div>
            </div>

        </section>
    </main>

    <footer class="footer">
        © 2025 Agri Marketplace & eCommerce.
    </footer>
</body>
</html>