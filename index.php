<?php require_once "php/auth.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>SkyShop Hub</title>
    <link rel="stylesheet" href="style/home.css">
    <script defer src="script/home.js"></script>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
    <script defer src="https://use.fontawesome.com/releases/v5.0.6/js/all.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">

</head>
<body>
  <section id="header">
    <a href="index.php"><img src="img/logo.png" style="width:200px" class="logo"> </a>

    <div>
      <ul id="navbar">
        <li><a class="active" href="index.php">Home</a></li>
        <li><a href="main/shop.php">Shop</a></li>
        <li><a href="main/cart.php">Cart</a></li>
        <li><a href="main/feedback.php">Feedback</a></li>
        <li><a href="guestabout.html">About Us</a></li>
        <?php if (isset($_SESSION['id'])): ?>
        <li><a href="php/fnc.logout.php">Logout</a></li>
        <?php else: ?>
        <li><a href="login.php">Login</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </section>
  
  <section > 
    <form class="search-box" action="main/shop.php" method="get">
      <input class="search-txt" type="text" name="q" placeholder="Search products...">
      <button class="seatch-btn" type="submit" style="background:none;border:0;cursor:pointer">
        <i class="fas fa-search"></i>
      </button>
    </form>
  </section>
  <br/>
  <br/>
  <br/>
  <br/>

  <div class="w3-content w3-section" style="width: 200%;">
    <img class="mySlides w3-animate-fading" src="img/1.jpg" style="width:100%">
    <img class="mySlides w3-animate-fading" src="img/2.jpg" style="width:100%">
    <img class="mySlides w3-animate-fading" src="img/3.jpg" style="width:100%">
    <img class="mySlides w3-animate-fading" src="img/4.jpg" style="width:100%">
  </div>
 
  <section>
    <div class="container">
        <div class="box">
          <img src="img/b2.jpg" style="width: 100%; height: 100%; margin: auto;"> 
          <div class="card-body">
            <p class="card-text">Electronic Devices</p>
          </div>
          </div>
          <div class="box">
            <img src="img/b3.jpg" style="width: 100%; height: 100%; margin: auto;"> 
            <div class="card-body">
              <p class="card-text">Health And Beauty</p>
            </div>
          </div>
          <div class="box">
            <img src="img/b5.jpg" style="width: 100%; height: 100%; margin: auto;">
            <div class="card-body">
              <p class="card-text">Sports And Outdoor</p>
            </div>
          </div>

          <div class="box">
            <img src="img/b1.jpg" style="width: 100%; height: 100%; margin: auto;">
            <div class="card-body">
              <p class="card-text">Baby And Toys</p>
            </div>
          </div>
      </div>
  </section>

<footer class="footer-distributed">

<div class="footer-l">

<h3>SkyShop<span> Hub</span></h3>

  <p class="footer-links">

    <a href="index.php" class="link-1">Home</a>

    <a href="main/feedback.php">Feedback</a>

    <a href="#">Terms and Condition</a>
  
    <a href="#">Privacy and policy</a>
</p>

				<p class="footer-c-n">Company Name © 2023</p>
			</div>

			<div class="footer-center">

				<div>
					<i class="address"></i>
					<p><span>444 Malabe</span> Colombo, Sri Lanka</p>
				</div>

				<div>
					<i class="phone"></i>
					<p>+</p>94 779020959
				</div>

				<div>
					<i class="email"></i>
					<p><a href="mailto:SkyShop@company.com">SkyShop@company.com</a></p>
				</div>

			</div>

			<div class="footer-r">

				<p class="footer-company-about">
					<span>About the company</span>
					Sky Shop Hub is a premier e-commerce company, offering a wide range of quality products at competitive prices. Our platform prioritizes customer satisfaction, providing a seamless and secure shopping experience for all.
				</p>

				<div class="footer-icons">
					<a href = "#"><image src="img/insta.jpeg" width="20" height="20"/><i class="fa fa-instagram"></i></a>
					<a href = "#"><image src="img/Twiter.jpeg" width="20" height="20"/><i class="fa fa-twitter"></i></a>
					<a href = "#"><image src="img/fb.jpeg" width="20" height="20"/><i class="fa fa-facebook"></i></a>
					<a href = "#"><image src="img/youtube.jpeg" width="20" height="20"/><i class="fa fa-youtube"></i></a>
				</div>

			</div>
</footer>

</body>
</html>