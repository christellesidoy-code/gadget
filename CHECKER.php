<?php
session_start();

// --- Demo gadget data ---
$gadgets = [
    ['id'=>201, 'name'=>'Smartphone X', 'price'=>550, 'stock'=>5, 'rating'=>4.9],
    ['id'=>202, 'name'=>'Wireless Headphones', 'price'=>120, 'stock'=>3, 'rating'=>4.7],
    ['id'=>203, 'name'=>'Smartwatch Pro', 'price'=>250, 'stock'=>4, 'rating'=>4.8],
    ['id'=>204, 'name'=>'Bluetooth Speaker', 'price'=>80, 'stock'=>6, 'rating'=>4.6],
];

// Initialize cart
if(!isset($_SESSION['cart'])) $_SESSION['cart'] = [];

// Add to cart
if(isset($_GET['add'])){
    $id = (int)$_GET['add'];
    if(!isset($_SESSION['cart'][$id])) $_SESSION['cart'][$id] = 0;
    $_SESSION['cart'][$id]++;
    header('Location: ' . strtok($_SERVER["REQUEST_URI"], '?'));
    exit;
}

// Total items in cart
$cartCount = array_sum($_SESSION['cart']);
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>The Gadget Store</title>
  <style>
    :root{
      --green:#123a31;
      --maroon:#8c2130;
      --gold:#e6c77a;
      --pill:#f0bebe;
      --pill-text:#5b1f1f;
      --max-width:1100px;
    }
    *{box-sizing:border-box}
    body{margin:0;font-family: 'Segoe UI', Roboto, Arial, sans-serif; background:var(--green); color:#fff; min-height:100vh; display:flex; flex-direction:column; align-items:center;}
    body::after{content:''; position:fixed; top:0;right:0;bottom:0; width:220px; background-image:url('https://images.unsplash.com/photo-1518779578993-ec3579fee39f?auto=format&fit=crop&w=600&q=60'); background-size:cover; background-repeat:repeat-y; z-index:0; box-shadow:-6px 0 8px rgba(0,0,0,0.3);}
    header{width:100%; background:var(--maroon); padding:18px 0 26px 0; text-align:center; z-index:2; box-shadow: inset 0 -6px 0 rgba(0,0,0,0.06);}
    .container{width:calc(100% - 240px); max-width:var(--max-width); padding:18px 24px 60px 24px; z-index:2;}
    h1.site-title{font-size:34px;margin:0;color:var(--gold);letter-spacing:1px}
    nav{display:flex;justify-content:center;gap:24px;margin-top:8px}
    nav a{color:#ffe;text-decoration:none;font-size:13px;text-transform:uppercase;letter-spacing:1px}
    main{display:grid;grid-template-columns:320px 1fr; gap:36px;align-items:start; padding-top:28px;}
    .hero{grid-column:2; text-align:center; padding-top:8px}
    .hero h2{color:var(--gold); font-size:36px; margin:10px 0 40px 0}
    .card{background:transparent;padding:6px;}
    .section-title{color:var(--gold); text-transform:uppercase; font-weight:700; letter-spacing:1px; margin-bottom:12px; border-bottom:2px solid rgba(255,255,255,0.06); padding-bottom:8px}
    .pill{background:var(--pill); color:var(--pill-text); padding:10px 12px; border-radius:8px; display:inline-block; font-weight:600; box-shadow:0 2px 0 rgba(0,0,0,0.08);}
    .pill.small{padding:8px 10px; font-weight:600}
    .pill.warn{background:#ffd3c3; color:#62211a}
    footer{width:100%; background:var(--maroon); color:#fff; text-align:center; padding:14px 6px; margin-top:auto; z-index:2;}
    @media (max-width:900px){body::after{display:none} .container{width:94%} main{grid-template-columns:1fr;} .hero{grid-column:1}}
  </style>
</head>
<body>
  <header>
    <div class="container">
      <div class="site-title">The Gadget Store</div>
      <nav>
        <a href="CHECKER.php">Availability Checker</a>
        <a href="#highlights">Product Highlights</a>
        <a href="#cart">Cart</a>
      </nav>
    </div>
  </header>

  <div class="container">
    <main>
      <aside class="card" aria-labelledby="avail">
        <div id="avail" class="section-title">Gadget Availability & Cart</div>
        <div>
          <?php foreach($gadgets as $g): 
            $remaining = $g['stock'] - ($_SESSION['cart'][$g['id']] ?? 0);
          ?>
            <div style="margin-bottom:12px; border-bottom:1px solid rgba(255,255,255,0.1); padding-bottom:8px">
              <strong style="color:var(--gold)"><?php echo htmlspecialchars($g['name']); ?></strong> - ₱<?php echo number_format($g['price'],2); ?><br>
              Stock Remaining: <?php echo $remaining; ?> <br>
              Rating: <?php echo $g['rating']; ?> stars <br>
              <a class="pill" href="?add=<?php echo $g['id']; ?>">Add to Cart</a>
            </div>
          <?php endforeach; ?>
        </div>
      </aside>

      <section class="hero">
        <h2>Welcome to My Gadget Store</h2>
        <p style="max-width:780px;margin:0 auto 26px auto;color:#dfeee6">Check gadget availability and add items to your cart.</p>

        <div style="background:rgba(255,255,255,0.02);padding:18px;border-radius:8px;display:inline-block; text-align:left;"> 
          <strong style="color:var(--gold)">Your Cart (Total Items: <?php echo $cartCount; ?>)</strong>
          <ul style="margin-top:12px; line-height:1.6; color:#dfeee6">
            <?php 
              if($cartCount==0) echo '<li>Cart is empty</li>'; 
              foreach($_SESSION['cart'] as $id=>$qty):
                $gadget = array_filter($gadgets, fn($x)=>$x['id']==$id);
                $gadget = array_values($gadget)[0];
            ?>
              <li><?php echo htmlspecialchars($gadget['name']); ?> x <?php echo $qty; ?> (Stock left: <?php echo $gadget['stock'] - $qty; ?>)</li>
            <?php endforeach; ?>
          </ul>
        </div>
      </section>
    </main>
  </div>

  <footer>
    Created by Sidoy,christelle Gaile T. © 2025
  </footer>
</body>
</html>
