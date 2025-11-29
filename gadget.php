<?php

session_start();

// -- Simple demo data and conversions --
// PRICE CONVERSION
$stringPrice = "250"; // string
$addNumber = 100; // integer
$totalPrice = (int)$stringPrice + $addNumber;
$priceMessage = "This gadget is in the ";
if ($totalPrice >= 1000) {
    $priceMessage .= "premium price range.";
} elseif ($totalPrice >= 500) {
    $priceMessage .= "mid-range price range.";
} else {
    $priceMessage .= "affordable price range.";
}

// RATING CONVERSION
$ratingString = "4.8stars";
$numericRating = (float)$ratingString; // casts until non-numeric
$ratingMessage = $numericRating >= 4.5 ? "Highly Rated Gadget!" : "Rating is average.";

// BOOLEAN CONVERSION
$availableString = "1";
$availableBool = (bool)$availableString; // true for non-empty '1'
$availabilityValue = (int)$availableBool + 1; // just to demonstrate arithmetic after conversion

// STRING CONCATENATION
$gadgetName = "Smartphone X";
$gadgetId = 201;
$concatenated = $gadgetName . $gadgetId;

// CART - simple session-based counter for demo gadgets
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if (isset($_GET['add'])) {
    $id = (int)$_GET['add'];
    if (!isset($_SESSION['cart'][$id])) $_SESSION['cart'][$id] = 0;
    $_SESSION['cart'][$id]++;
    // redirect to avoid repeated GET when refreshing
    header('Location: ' . strtok($_SERVER["REQUEST_URI"], '?'));
    exit;
}

$cartCount = array_sum($_SESSION['cart']);

?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>The Gadget Store</title>
    <style>
        /* Reset & base */
        *{box-sizing:border-box}
        body{margin:0;font-family: 'Poppins', Arial, sans-serif;background:#083827;color:#e6d6a6}
        a{color:inherit;text-decoration:none}

        /* Top header */
        header{background:#083827;padding:20px 0;text-align:center}
        header h1{margin:0;color:#e6d6a6;font-size:34px;letter-spacing:1px}

        /* Nav strip */
        .nav-strip{background:#7c1720;color:#fff;padding:10px 0;font-size:13px}
        .nav-strip .container{display:flex;gap:20px;justify-content:center;align-items:center}
        .nav-strip a{color:#fff;padding:6px 8px}

        /* Layout */
        .container{max-width:1100px;margin:30px auto;padding:0 20px}
        .main{display:flex;gap:40px}

        /* Left column */
        .left{flex:1}
        .section-title{font-weight:700;letter-spacing:1px;margin:28px 0 12px;color:#e6d6a6}

        /* Cards */
        .pill{display:inline-block;background:#f2b8b0;color:#6b2221;padding:8px 12px;border-radius:8px;margin:8px 0;box-shadow:0 1px 0 rgba(0,0,0,0.15)}
        .pill small{font-weight:600}

        /* Right decorative column as repeating background */
        .right-decoration{
            width:220px;background-image:url('img/f.jpg');background-repeat:repeat-y;background-size:contain;border-left:1px solid rgba(0,0,0,0.05)
        }

        /* Footer */
        footer{background:#7c1720;color:#fff;text-align:center;padding:12px 0;margin-top:20px}

        /* Responsive */
        @media (max-width:900px){
            .main{flex-direction:column}
            .right-decoration{width:100%;height:120px;background-position:center}
        }

        /* A little header welcome in center */
        .welcome{max-width:1100px;margin:0 auto;text-align:center;padding-top:6px}
        .welcome h2{color:#e6d6a6;margin:14px 0;font-size:28px}

        /* small muted text */
        .muted{color:#c9b98b}
    </style>
</head>
<body>
    <header>
        <h1>The Gadget Store</h1>
    </header>
    <nav class="nav-strip">
        <div class="container">
            <a href="#">AVAILABILITY CHECKER</a>
            <span>|</span>
            <a href="#">PRODUCT HIGHLIGHTS</a>
            <span>|</span>
            <a href="#">PRICE CONVERSION</a>
            <span>|</span>
            <a href="#">GADGET DETAILS</a>
        </div>
    </nav>

    <div class="welcome">
        <h2>Welcome to My Gadget Store</h2>
    </div>

    <div class="container main">
        <div class="left">

            <h3 class="section-title">PRICE CONVERSION</h3>
            <div class="pill">String Price: <small><?php echo htmlspecialchars($stringPrice); ?></small></div><br>
            <div class="pill">Number Added: <small><?php echo $addNumber; ?></small></div><br>
            <div class="pill">Total Price (String + Number): <small><?php echo $totalPrice; ?></small></div><br>
            <div class="pill"><?php echo htmlspecialchars($priceMessage); ?></div>

            <h3 class="section-title">RATING CONVERSION</h3>
            <div class="pill">Original Rating (String): <small><?php echo htmlspecialchars($ratingString); ?></small></div><br>
            <div class="pill">Numeric Rating After Conversion: <small><?php echo $numericRating; ?></small></div><br>
            <div class="pill"><?php echo $ratingMessage; ?></div>

            <h3 class="section-title">BOOLEAN CONVERSION</h3>
            <div class="pill">Available (String '1'): <small><?php echo htmlspecialchars($availableString); ?></small></div><br>
            <div class="pill">Availability + true: <small><?php echo $availabilityValue; ?></small></div>

            <h3 class="section-title">STRING CONCATENATION</h3>
            <div class="pill">Gadget Name: <small><?php echo htmlspecialchars($gadgetName); ?></small></div><br>
            <div class="pill">Gadget ID: <small><?php echo $gadgetId; ?></small></div><br>
            <div class="pill">Concatenated Result: <small><?php echo htmlspecialchars($concatenated); ?></small></div>

            <h3 class="section-title">ADDING GADGET TO CART</h3>
            <div class="pill">Added to cart: <small><?php echo htmlspecialchars($gadgetName); ?> x<?php echo isset($_SESSION['cart'][$gadgetId]) ? (int)$_SESSION['cart'][$gadgetId] : 0; ?></small></div>
            <div style="margin-top:10px">
                <!-- add links to increment cart for demo -->
                <a class="pill" href="?add=<?php echo $gadgetId; ?>">Add <?php echo htmlspecialchars($gadgetName); ?> +1</a>
                <span style="margin-left:12px;color:#c9b98b">(Cart total items: <?php echo $cartCount; ?>)</span>
            </div>

            <h3 class="section-title"> PRODUCT LIST</h3>
            <?php
                $products = [
                    ['id'=>201,'name'=>'Smartphone X','price'=>350,'rating'=>4.8,'available'=>true],
                    ['id'=>202,'name'=>'Wireless Headphones','price'=>150,'rating'=>4.5,'available'=>true],
                    ['id'=>203,'name'=>'Smartwatch Pro','price'=>200,'rating'=>4.3,'available'=>false],
                ];
            ?>
            <div style="margin-top:8px">
                <?php foreach($products as $p): ?>
                    <div style="margin-bottom:12px">
                        <div class="pill" style="display:inline-block;min-width:220px"><?php echo htmlspecialchars($p['name']); ?> - ₱<?php echo number_format($p['price'],2); ?></div>
                        <a class="pill" href="?add=<?php echo (int)$p['id']; ?>">Add to cart</a>
                    </div>
                <?php endforeach; ?>
            </div>

            <footer style="margin-top:40px">
                <div style="padding:14px 0;color:#fff;background:#7c1720;border-radius:6px;text-align:center">Created by Sidoy Christelle Gaile T., WD - 202 © 2025</div>
            </footer>

        </div>

        <div class="right-decoration" aria-hidden="true"></div>
    </div>

</body>
</html>
