<?php
$email = isset($_GET['email']) ? htmlspecialchars($_GET['email']) : null;
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
        integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="st.css">
    <title>M-Mart</title>
</head>

<body>
    <header>
        <div class="navbar">
            <div class="nav-logo border">
                <div class="logo"></div>
            </div>
            <div class="nav-add border">
                <p class="add-first">Deliver to</p>
                <div class="add-icon">
                    <i class="fa-solid fa-location-dot"></i>
                    <p class="add-second">india</p>
                </div>
            </div>
            <div class="nav-search">
                <select class="search-select">
                    <option>All</option>
                </select>
                <input type="text" id="search" placeholder="Search" onkeyup="showSuggestions()">
                <div id="suggestions"></div>
                <div class="Search-icon">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </div>
            </div>  

          <?php
$email = isset($_GET['email']) ? htmlspecialchars($_GET['email']) : null;
?>

<div class="nav-signin border">
    <?php if ($email): ?>
        <button class="dropdown-main">
            <p><span>Welcome,</span></p>
            <p class="nav-second"><?= $email ?></p>
        </button>
    <?php else: ?>
        <button class="dropdown-main">
            <p><span>Hello, sign in</span></p>
            <p class="nav-second">Account & Lists</p>
        </button>
        <br><br>
        <div class="dropdown-menu">
            <center> <a href="auth.php"><button class="signin">
                    Sign In
                </button>
    </a>
            </center>
            
        </div>
    <?php endif; ?>
</div>


        </div>
        <br>
        <br>
        <br>
        <div class="panel ">
            <div class="panel-all border">
                <button id="openSlicer" class="menu-btn">☰ All</button>
            </div>
            <div id="slicer" class="slicer">
                <div class="slicer-header">
                    <button id="closeSlicer" class="close-btn">&times;</button>
                    
                </div>

                <div class="slicer-content">
                    <h1>Category</h1>
                    <br><br>
                    <h2> <label><a href="clothes/M-Mart Clothes.html">👕 Clothes</a></label><br>
                        <label><a href="Health & Personal Care/Health & Personal Care.html">💊 Health & Personal Care</a></label><br>
                        <label><a href="Furniture/Furniture.html">🛋️ Furniture</a></label><br>
                        <label><a href="Electronics/Electronics.html">💻 Electronics</a></label><br>
                        <label><a href="beauty/beauty.html">💄 Beauty Products</a></label><br>
                        <label><a href="petcare/petcare.html">🐶 Pet Care</a></label><br>
                        <label><a href="toys/toys.html">🧸 Toys</a></label><br>
                        <label><a href="discover fashion trend/discover.html">👗 Discover Fashion Trend</a></label><br>
                    </h2>
                </div>
            </div>

            <div class="overlay" id="overlay"></div>

            <div class="panel-ops ">
                <a href="todays deal/todaysdeal.html"><button class="btn">Today's Deal</button></a>
                <a href="Customer service.html"><button class="btn">Customer service</button></a>
                <a href="gift card/giftcard.html"><button class="btn">Gift Card</button></a>
                <a href="beauty/bestseller.html"><button class="btn">Best Seller</button></a>
            </div>
            <div class="panel-deals border ">
                Shop Deals in Electronics
            </div>
        </div>
    </header>
    <div class="hero-section">
        <div class="hero-msg">
            <p>You are on M-mart.com. You can also shop on M-mart India for millions of products with fast local
                delivery .<a> click here to go to M-mart.in</a></p>
        </div>
    </div>

    <div class="shop-section">
        <div class="box1 box">
            <div class="box-content"></div>
            <h2>Clothes</h2>
            <div class="box-img" style="background-image: url('box1_image.jpg');"></div>
            <a href="clothes/M-Mart Clothes.html">
                <center><button class="button-86" role="link">See More</button>
                </center>
            </a>
        </div>
        <div class="box2 box">
            <div class="box-content"></div>
            <h2>Health & Personal Care</h2>
            <div class="box-img" style="background-image: url('box2_image.jpg');"></div>
            <center><a href="Health & Personal Care/Health & Personal Care.html">
                    <center><button class="button-86" role="link">See More</button>
                    </center>
                </a>
        </div>
        <div class="box3 box">
            <div class="box-content"></div>
            <h2>Furniture</h2>
            <div class="box-img" style="background-image: url('box3_image.jpg');"></div>
            <center><a href="Furniture/Furniture.html">
                    <center><button class="button-86" role="link">See More</button>
                    </center>
                </a>
        </div>
        <div class="box4 box">
            <div class="box-content"></div>
            <h2>Electronics</h2>
            <div class="box-img" style="background-image: url('box4_image.jpg');"></div>
            <center><a href="Electronics/Electronics.html">
                    <center><button class="button-86" role="link">See More</button>
                    </center>
                </a>
        </div>
        <div class="box1 box">
            <div class="box-content"></div>
            <h2>Beauty Products</h2>
            <div class="box-img" style="background-image: url('box5_image.jpg');"></div>
            <center><a href="beauty/beauty.html">
                    <center><button class="button-86" role="link">See More</button>
                    </center>
                </a>
        </div>
        <div class="box2 box">
            <div class="box-content"></div>
            <h2>Pet Care</h2>
            <div class="box-img" style="background-image: url('box6_image.jpg');"></div>
            <center><a href="petcare/petcare.html">
                    <center><button class="button-86" role="link">See More</button>
                    </center>
                </a>
        </div>
        <div class="box3 box">
            <div class="box-content"></div>
            <h2>Toys </h2>
            <div class="box-img" style="background-image: url('box7_image.jpg');"></div>
            <center><a href="toys/toys.html">
                    <center><button class="button-86" role="link">See More</button>
                    </center>
                </a>
        </div>
        <div class="box4 box">
            <div class="box-content"></div>
            <h2>Discover Fashion Trend </h2>
            <div class="box-img" style="background-image: url('box8_image.jpg');"></div>
            <center><a href="discover fashion trend/discover.html">
                    <center><button class="button-86" role="link">See More</button>
                    </center>
                </a>
        </div>
    </div>

    <footer class="footer">
    <div class="back-to-top">Back to top</div>

    <div class="footer-content">
      <div class="footer-section">
        <h3>Get to Know Us</h3>
        <ul>
          <li><a href="#">About M-Mart</a></li>
          <li><a href="#">Careers</a></li>
          <li><a href="#">Press Releases</a></li>
          <li><a href="#">M-Mart Science</a></li>
        </ul>
      </div>

      <div class="footer-section">
        <h3>Connect with Us</h3>
        <ul>
          <li><a href="#">Facebook</a></li>
          <li><a href="#">Twitter</a></li>
          <li><a href="#">Instagram</a></li>
        </ul>
      </div>

      <div class="footer-section">
        <h3>Make Money with Us</h3>
        <ul>
          <li><a href="#">Sell on M-Mart</a></li>
          <li><a href="#">Sell under M-Mart Accelerator</a></li>
          <li><a href="#">Protect and Build Your Brand</a></li>
          <li><a href="#">M-Mart Global Selling</a></li>
          <li><a href="#">Supply to M-Mart</a></li>
          <li><a href="#">Become an Affiliate</a></li>
          <li><a href="#">Fulfilment by M-Mart</a></li>
          <li><a href="#">Advertise Your Products</a></li>
          <li><a href="#">M-Mart Pay on Merchants</a></li>
        </ul>
      </div>

      <div class="footer-section">
        <h3>Let Us Help You</h3>
        <ul>
          <li><a href="#">Your Account</a></li>
          <li><a href="#">Returns Centre</a></li>
          <li><a href="#">Recalls and Product Safety Alerts</a></li>
          <li><a href="#">100% Purchase Protection</a></li>
          <li><a href="#">M-Mart App Download</a></li>
          <li><a href="#">Help</a></li>
        </ul>
      </div>
    </div>
    <div class="foot-panel3">
    <div class="logo"></div>
  </div>
  <div class="foot-panel4">
    <div class="pages">
      <a>Conditions of Use</a>
      <a>Privacy Notice</a>
      <a>Your Ads Privacy Choices</a>
    </div>
    <div class="copyright">
      © 1996-2025, M-Mart.com, Inc. or its affiliates
    </div>
  </div>
  </footer>
</body>
<script src="m-mart main.js"></script>
</html>