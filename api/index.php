<?php
session_start();

if(isset($_POST['login'])){

    $username = $_POST['username'];
    $password = $_POST['password'];

    if($username == "coolbags" && $password == "1234"){

        $_SESSION['login'] = true;

        header("Location: store.php");
        exit();

    }else{
        $error = "Wrong Username or Password!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>👜CoolBags Luxury</title>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Arial;
}

body{
background:#f7ebe8;
overflow-x:hidden;
}

header{
position:fixed;
top:0;
width:100%;
padding:25px 70px;
display:flex;
justify-content:space-between;
align-items:center;
background:rgba(255,245,240,0.9);
backdrop-filter:blur(8px);
z-index:1000;
}

.logo{
font-size:32px;
font-weight:bold;
color:#7b4b3a;
letter-spacing:2px;
}

nav a{
color:#7b4b3a;
text-decoration:none;
margin-left:30px;
font-size:17px;
transition:0.3s;
font-weight:bold;
}

nav a:hover{
color:#d8a7b1;
}

.hero{
height:100vh;
background:
linear-gradient(rgba(123,75,58,0.3),rgba(123,75,58,0.3)),
url('../public/images/bg.jpg');

background-size:cover;
background-position:center;

display:flex;
align-items:center;
justify-content:center;
}

.login-box{
width:420px;
background:rgba(255,245,240,0.95);
padding:50px;
border-radius:25px;
backdrop-filter:blur(8px);
box-shadow:0 0 40px rgba(0,0,0,0.15);
text-align:center;
}

.login-box h1{
font-size:55px;
color:#7b4b3a;
margin-bottom:10px;
}

.login-box span{
color:#d8a7b1;
}

.login-box p{
color:#7b4b3a;
margin-bottom:30px;
}

.input-box{
margin-bottom:20px;
}

.input-box input{
width:100%;
padding:15px;
border:none;
border-radius:12px;
background:#fff;
color:#7b4b3a;
font-size:16px;
border:1px solid #e4cfc8;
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

.error{
color:red;
margin-top:15px;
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

<div class="hero">

<div class="login-box">

<h1>Cool<span>Bags</span></h1>

<p>Luxury Fashion Collection</p>

<form method="POST">

<div class="input-box">
<input type="text" name="username" placeholder="Username">
</div>

<div class="input-box">
<input type="password" name="password" placeholder="Password">
</div>

<button type="submit" name="login">
Enter Store
</button>

</form>

<?php
if(isset($error)){
echo "<div class='error'>$error</div>";
}
?>

</div>

</div>

</body>
</html>