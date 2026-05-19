<?php
session_start();

if(!isset($_SESSION['login'])){
header("Location:index.php");
exit();
}

$products = [

[
"name"=>"CHANEL Bag",
"price"=>4700,
"image"=>"../public/images/chanel.jpg"
],
[
"name"=>"HERMES Bag",
"price"=>11500,
"image"=>"../public/images/hermes.jpg"
],

[
"name"=>"GUCCI Bag",
"price"=>1500,
"image"=>"../public/images/gucci.jpg"
],

[
"name"=>"LOUIS VUITTON Bag",
"price"=>2600,
"image"=>"../public/images/luis vitton.jpg"
],

[
"name"=>"PRADA Bag",
"price"=>1600,
"image"=>"../public/images/prada.jpg"
],


[
"name"=>"DIOR Bag",
"price"=>5000,
"image"=>"../public/images/dior.jpg"
],

[
"name"=>"FENDI Bag",
"price"=>3500,
"image"=>"../public/images/fendi.jpg"
],

[
"name"=>"YSL Bag",
"price"=>2000,
"image"=>"../public/images/ysl.jpg"
]

];

if(isset($_POST['add'])){

$_SESSION['cart'][] = [

"name"=>$_POST['name'],
"price"=>$_POST['price'],
"image"=>$_POST['image']

];

header("Location: panier.php");
exit();

}

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Luxury Store</title>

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

.banner{
height:350px;
background:
linear-gradient(rgba(123,75,58,0.3),rgba(123,75,58,0.3)),
url('../public/images/bg.jpg');

background-size:cover;
background-position:center;

display:flex;
justify-content:center;
align-items:center;
font-size:70px;
font-weight:bold;
color:white;
}

.banner span{
color:#ffd6df;

}

.products{
padding:80px;
display:grid;
grid-template-columns:repeat(auto-fit,minmax(300px,1fr));
gap:40px;
}

.card{
background:#fff5f0;
border-radius:25px;
overflow:hidden;
transition:0.4s;
box-shadow:0 5px 20px rgba(0,0,0,0.08);
}

.card:hover{
transform:translateY(-10px);
}

.card img{
width:100%;
height:380px;
object-fit:cover;
background:#e8d5cf;
}

.content{
padding:25px;
}

.content h2{
margin-bottom:15px;
font-size:28px;
color:#7b4b3a;
}

.price{
font-size:24px;
margin-bottom:20px;
font-weight:bold;
color:#d8a7b1;
}

button{
width:100%;
padding:15px;
border:none;
border-radius:12px;
background:#d8a7b1;
font-size:17px;
font-weight:bold;
cursor:pointer;
transition:0.3s;
color:white;
}

button:hover{
background:#7b4b3a;
}

</style>
</head>

<body>

<header>

<div class="logo">
👜CoolBags
</div>

<nav>
<a href="index.php">Home</a>
<a href="store.php">Store</a>
<a href="panier.php">Panier</a>
</nav>

</header>

<div class="banner">
Luxury <span>Bags</span>
</div>

<div class="products">

<?php foreach($products as $product){ ?>

<div class="card">

<img src="<?php echo $product['image']; ?>">

<div class="content">

<h2><?php echo $product['name']; ?></h2>

<div class="price">
$<?php echo $product['price']; ?>
</div>

<form method="POST">

<input type="hidden" name="name" value="<?php echo $product['name']; ?>">

<input type="hidden" name="price" value="<?php echo $product['price']; ?>">

<input type="hidden" name="image" value="<?php echo $product['image']; ?>">

<button type="submit" name="add">
Add To Cart
</button>

</form>

</div>

</div>

<?php } ?>

</div>

</body>
</html>