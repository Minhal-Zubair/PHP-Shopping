<nav class="glass-nav">
    <div class="nav-logo">LUXE<span>STORE</span></div>
    <div class="nav-links">
    <a href="shop.php">Home</a>
    <a href="all-products.php">Shop</a>
    
    <!-- Dynamic Cart Icon with Badge -->
    <a href="cart.php" style="position: relative; display: inline-block;">
        <i class="fa-solid fa-cart-shopping" style="font-size: 1.2rem;"></i>
        <?php 
            // Count total items in this user's cart
            $uid = $_SESSION['uid'];
            $cart_count_res = $conn->query("SELECT SUM(qty) as total FROM cart WHERE userid = $uid");
            $cart_count_row = $cart_count_res->fetch_assoc();
            $cart_count = $cart_count_row['total'] ?? 0;
            
            if($cart_count > 0): 
        ?>
            <span style="position: absolute; top: -12px; right: -12px; background: var(--primary); color: white; font-size: 10px; font-weight: bold; padding: 2px 6px; border-radius: 50%; border: 2px solid var(--dark);">
                <?= $cart_count ?>
            </span>
        <?php endif; ?>
    </a>

    <!-- User Profile Section -->
    <a href="profile.php" style="margin-left: 20px;">
        <i class="fa-solid fa-circle-user" style="color: var(--primary); font-size: 1.4rem; vertical-align: middle;"></i>
        <span style="margin-left: 5px; font-weight: 600;"><?= $_SESSION['uname'] ?></span>
    </a>

    <a href="logout.php" style="opacity: 0.6;"><i class="fa-solid fa-power-off"></i></a>
</div>
</nav>

<style>
.glass-nav {
    position: fixed; top: 0; width: 100%; z-index: 1000;
    display: flex; justify-content: space-between; align-items: center;
    padding: 15px 8%; background: rgba(15, 23, 42, 0.8);
    backdrop-filter: blur(10px); border-bottom: 1px solid rgba(255,255,255,0.1);
}
.nav-logo { color: white; font-size: 24px; font-weight: bold; letter-spacing: 2px; }
.nav-logo span { color: #6366f1; }
.nav-links a { color: white; text-decoration: none; margin-left: 30px; transition: 0.3s; font-size: 14px; }
.nav-links a:hover { color: #6366f1; }
.cart-btn { background: #6366f1; padding: 8px 15px; border-radius: 8px; }
</style>