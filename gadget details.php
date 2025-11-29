<?php
// VERY SIMPLE PHP FOR BEGINNERS - GADGET STORE

// Featured gadget (string)
$favGadget = "Smartphone X";

// Top picks (array of strings)
$topPicks = ["Smartphone X", "Wireless Headphones", "Smartwatch Pro"];

// Gadget highlights (basic array)
$gadgetHighlights = [
    ["type" => "Smartphone X", "price" => "$350", "pop" => "95%", "rating" => "4.8"],
    ["type" => "Wireless Headphones", "price" => "$150", "pop" => "90%", "rating" => "4.6"],
    ["type" => "Smartwatch Pro", "price" => "$200", "pop" => "85%", "rating" => "4.4"]
];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Gadget Details</title>
    <style>
        body {
            background:#083827;
            color:white;
            font-family:Arial, sans-serif;
            margin:0;
            padding:0;
        }
        h1, h2 { text-align:center; color:#f3d9a6; }
        .nav {
            background:#7c1720;
            padding:12px;
            text-align:center;
        }
        .nav a {
            color:white;
            margin:0 15px;
            text-decoration:none;
        }
        .container {
            max-width:1100px;
            margin:auto;
            padding:20px;
        }
        .box {
            background:#ffd3d3;
            color:#702626;
            padding:10px;
            border-radius:6px;
            display:inline-block;
            margin:10px 0;
        }
        .table-box {
            background:#f7cfcf;
            padding:15px;
            border-radius:10px;
        }
        table {
            width:100%;
            border-collapse:collapse;
            margin-top:10px;
        }
        table th {
            background:#7c1720;
            color:white;
            padding:10px;
        }
        table td {
            background:#a6222c;
            color:white;
            padding:10px;
            text-align:center;
        }
        footer {
            background:#7c1720;
            color:white;
            text-align:center;
            padding:10px;
            margin-top:20px;
        }
        .right-decoration{
            width:220px;
            background-image:url('img/f.jpg');
            background-repeat:repeat-y;
            background-size:contain;
            border-left:1px solid rgba(0,0,0,0.05);
        }
    </style>
</head>
<body>

<div class="right-decor"></div>

<h1>The Gadget Store</h1>

<div class="nav">
    <a href="CHECKER.php">AVAILABILITY CHECKER</a> |
    <a href="">PRODUCT HIGHLIGHTS</a> |
    <a href="gadget.php">PRICE CONVERSION</a> |
    <a href="gadget details.php">GADGET DETAILS</a>
</div>

<h2>Welcome to My Gadget Store</h2>

<div class="container">

    <h3>FEATURED GADGET DETAILS</h3>
    <div class="box">
        Hello Gadget Enthusiast, your favorite gadget is <b><?php echo $favGadget; ?></b>.
    </div>

    <h3>TOP GADGET PICKS</h3>
    <ul>
        <?php foreach ($topPicks as $gadget): ?>
            <li><?php echo $gadget; ?></li>
        <?php endforeach; ?>
    </ul>

    <div class="box">You have a great variety of top gadgets!</div>

    <h3>GADGET HIGHLIGHTS</h3>

    <div class="table-box">
        <table>
            <tr>
                <th>GADGET TYPE</th>
                <th>PRICE</th>
                <th>POPULARITY</th>
                <th>CUSTOMER RATING</th>
            </tr>

            <?php foreach ($gadgetHighlights as $item): ?>
                <tr>
                    <td><?php echo $item["type"]; ?></td>
                    <td><?php echo $item["price"]; ?></td>
                    <td><?php echo $item["pop"]; ?></td>
                    <td><?php echo $item["rating"]; ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>
</div>

<footer>
    Created by <b>Sidoy,Christelle Gaile t.</b>, WD - 202 <br> © 2025
</footer>

</body>
</html>
