<?php
session_start();

if(!isset($_SESSION['login'])){
header("Location:index.php");
exit();
}

if(isset($_GET['clear'])){
unset($_SESSION['cart']);
header("Location: panier.php");
exit();
}

$total = 0;

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Panier</title>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Arial;
}

body{
background:#f7ebe8;
color:#7b4b3a;
}

header{
padding:25px 70px;
background:#fff5f0;
display:flex;
justify-content:space-between;
align-items:center;
}

.logo{
font-size:30px;
font-weight:bold;
color:#7b4b3a;
}

nav a{
color:#7b4b3a;
text-decoration:none;
margin-left:30px;
font-weight:bold;
}

.container{
width:85%;
margin:60px auto;
background:#fff5f0;
padding:40px;
border-radius:25px;
box-shadow:0 5px 20px rgba(0,0,0,0.08);
}

.container h1{
font-size:45px;
margin-bottom:30px;
color:#7b4b3a;
}

.item{
display:flex;
justify-content:space-between;
align-items:center;
background:#fceeee;
padding:20px;
margin-bottom:20px;
border-radius:20px;
}

.left{
display:flex;
align-items:center;
gap:20px;
}

.left img{
width:130px;
height:130px;
object-fit:cover;
border-radius:15px;
background:#e8d5cf;
}

.price{
font-size:24px;
font-weight:bold;
color:#d8a7b1;
}

.total{
margin-top:40px;
text-align:right;
font-size:40px;
color:#7b4b3a;
font-weight:bold;
}

.buttons{
margin-top:40px;
display:flex;
justify-content:space-between;
}

.btn{
padding:15px 35px;
background:#d8a7b1;
color:white;
text-decoration:none;
border-radius:12px;
font-weight:bold;
transition:0.3s;
}

.btn:hover{
background:#7b4b3a;
}

.empty{
text-align:center;
padding:100px;
font-size:30px;
}

</style>
</head>

<body>

<header>

<div class="logo">
👜CoolBags
</div>

<nav>
<a href="store.php">Store</a>
<a href="panier.php">Panier</a>
</nav>

</header>

<div class="container">

<h1>Your Shopping Cart</h1>

<?php

if(!empty($_SESSION['cart'])){

foreach($_SESSION['cart'] as $item){

$total += $item['price'];

?>

<div class="item">

<div class="left">

<img src="<?php echo $item['image']; ?>">

<div>
<h2><?php echo $item['name']; ?></h2>
</div>

</div>

<div class="price">
$<?php echo $item['price']; ?>
</div>

</div>

<?php } ?>

<div class="total">
Total : $<?php echo $total; ?>
</div>

<div class="buttons">

<a class="btn" href="store.php">
Continue Shopping
</a>

<a class="btn" href="panier.php?clear=true">
Clear Cart
</a>

</div>

<?php } else { ?>

<div class="empty">
Your cart is empty 👜
</div>

<?php } ?>

</div>

</body>
</html>