<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trends</title>
    <link rel="icon" type="image/svg+xml" href="favicon.svg">
    <link rel="stylesheet" href="style.css">
    <script src="https://kit.fontawesome.com/f30fac2c61.js" crossorigin="anonymous"></script>
    <link
        href="https://fonts.googleapis.com/css2?family=Abril+Fatface&family=Catamaran:wght@200&family=Courgette&family=Edu+TAS+Beginner:wght@700&family=Lato:wght@300;900&family=Mukta:wght@700&family=Mulish:wght@300&family=Open+Sans&family=PT+Sans:ital,wght@1,700&family=Poppins:wght@300&family=Raleway:wght@100&family=Roboto&family=Roboto+Condensed:wght@700&family=Roboto+Slab&display=swap"
        rel="stylesheet">
    <link
        href="https://fonts.googleapis.com/css2?family=Abril+Fatface&family=Catamaran:wght@200&family=Courgette&family=Edu+TAS+Beginner:wght@700&family=Lato:wght@300;900&family=Mukta:wght@700&family=Mulish:wght@300&family=Open+Sans&family=PT+Sans:ital,wght@1,700&family=Piedra&family=Poppins:wght@300&family=Raleway:wght@100&family=Roboto&family=Roboto+Condensed:wght@700&family=Roboto+Slab&display=swap"
        rel="stylesheet">

</head>

<body>
    <div class="container">
        <nav>
            <div class="logo">
                <a href="#" class="logo-link" aria-label="Refresh Trends page" onclick="window.location.reload(); return false;">
                    <h1>Trends</h1>
                </a>
            </div>
            <ul>
                <li>
                    <a id="home" onclick="home()">Home</a>
                    <a id="shop" onclick="shop()">Shops</a>
                    <a id="blog" onclick="blog()">Blog</a>
                    <a id="about" onclick=" about()">About</a>
                    <a id="contact" onclick="contact()">Contact</a>
                    <i onclick="addItem()" class="fa-sharp fa-solid fa-cart-shopping"></i>\n                    <button type="button" id="themeToggle" class="theme-toggle" aria-label="Change website colour theme" title="Change website colour theme"><i class="fa-solid fa-palette" aria-hidden="true"></i><span>Theme</span></button>
                </li>
            </ul>
        </nav>

        <div class="mainPage">
            <div class="text">
                <h2>Trends...</h2>
                <h1 class="heads">Super Value Deals</h1>
                <h1>On All Products</h1>
                <p>Lorem ipsum dolor, sit amet consectetur adipisicing elit. Nisi</p>
                <button>Explore</button>
            </div>
            <img src="bj1.png" alt="">
        </div>



        <div class="cardMen">
            <div class="head">
                <h1>Trends <span>Men's Wear</span></h1>
            </div>
            <div class="card" id="item1">
                <div class="crd">
                    <img src="srt1.webp" alt="" onclick="showCard(this)">
                    <div class="txt">
                        <h3>Cutton Trending Shirt's</h3>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star-half-stroke"></i><br>
                        <button onclick="add(item1)">Add To Cart</button>
                    </div>
                </div>
                <div class="crd">
                    <img src="srt2.webp" alt="" onclick="showCard(this)">
                    <div class="txt">
                        <h3>Cutton Trending Shirt's</h3>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star-half-stroke"></i><br>
                        <button>Add To Cart</button>
                    </div>
                </div>
                <div class="crd">
                    <img src="srt6.webp" alt="" onclick="showCard(this)">
                    <div class="txt">
                        <h3>Cutton Trending Shirt's</h3>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star-half-stroke"></i><br>
                        <button>Add To Cart</button>
                    </div>
                </div>
            </div>
        </div>


        <div class="cardgirl">
            <div class="head">
                <h1>Trends <span>Women's Wear</span></h1>
            </div>

            <div class="card">
                <div class="crd">
                    <img src="wn6.webp" alt="" onclick="showCard(this) ">
                    <div class="txt">
                        <h3>Trending Girl Tops</h3>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star-half-stroke"></i><br>
                        <button>Add To Cart</button>
                    </div>
                </div>
                <div class="crd">
                    <img src="wn4.webp" alt="" onclick="showCard(this) ">
                    <div class="txt">
                        <h3>Trending Girl Tops</h3>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star-half-stroke"></i><br>
                        <button>Add To Cart</button>
                    </div>
                </div>
                <div class="crd">
                    <img src="wn5.webp" alt="" onclick="showCard(this)">
                    <div class="txt">
                        <h3>Trending Girl Tops</h3>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star-half-stroke"></i><br>
                        <button>Add To Cart</button>
                    </div>
                </div>
            </div>
        </div>

        <!--Full cart  -->
        <div class="fullPage">
            <img id="cartImg" src=" " alt="">
            <div class="cartText">
                <h1>Trends Offer : Trending Shop <br> Now</h1>
                <h2>Special Price</h2>
                <h2>$11</h2>
                <p>Lorem ipsum dolor sit, amet consectetur adipisicing.</p>
                <p>Lorem ipsum dolor sit, amet consectetur adipisicing.</p>
                <p>Lorem ipsum dolor sit, amet consectetur adipisicing.</p>
                <div class="btn">
                    <button>Buy Now</button>
                    <button onclick="addToCart()">Add To Cart</button>

                </div>
                <div class="btns">
                    <button class="relode" onclick="location.reload()">Back </button>
                </div>
            </div>
            

        </div>

        <!-- add to cart -->
        <div class="addCart">

        </div>

        <div class="blogContent">
            <div class="head">
                <h1>Trends Top <span>Blog's</span></h1>
            </div>

            <div class="trd">
                <div class="trending">
                    <img src="tr1.webp" alt="">
                    <div class="txt">
                        <h3>Trending Girl Cloths</h3><br>
                        <p>Lorem ipsum dolor sit amet consectetur, adipisicing elit. Autem, animi expedita?</p><br>
                        <a href="https://influencermarketinghub.com/best-fashion-blogs/">Read More</a>
                    </div>
                </div>
                <div class="trending">
                    <img src="tr3.webp" alt="">
                    <div class="txt">
                        <h3>Trending Boys Cloths</h3> <br>
                        <p>Lorem ipsum dolor sit amet consectetur, adipisicing elit. Autem, animi expedita?</p><br>
                        <a href="https://www.apetogentleman.com/">Read More</a>
                    </div>
                </div>

            </div>
        </div>

        <div class="about">
            <div class="aboutText">
                <h1>#Know Us...</h1>
                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Doloribus, iure eos!</p>
            </div>

            <div class="aboutus">
                <img src="lap.png" alt="">
                <div class="dumiText">
                    <h1>Who we are ?</h1>
                    <p>Lorem ipsum dolor, sit amet consectetur adipisicing Dolorum corrupti consequuntur sunt ipsam
                        aperiam vel magni sequi eos sit amet consectetur adipisicing Dolorum corrupti consequuntur sunt
                        ipsam aperiam vel magni sequi eos atque nam maxime dolorem fuga, rem eum iure quidem! Illo
                        corporis, asperiores ipsum excepturi voluptates necessitatibus consectetur odit omnis hic
                        praesentium autem, officiis dignissimos assumenda saepe.</p>
                </div>
            </div>
        </div>

        <!-- contact -->

        <div class="contact">
            <div class="contactBanner">
                <h1>#Let's Connect</h1>
                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Doloribus, iure eos!</p>

            </div>
            <div class="connect">
                <div class="connectText">
                    <h1>Visit Our Office or Contact <br> Us Today</h1>
                    <p>Address : Dablin Park, England, New york</p>
                    <p>Contact : dumiemail@gmail.com</p>
                    <p>Number : 999999000011</p>
                </div>
                <img src="map.PNG" alt="">
            </div>

            <div class="form">
                <h1>Connect with Us. Fill Form</h1>
                <form action="backend/contact.php" method="POST">
                    <input type="text" name="first_name" placeholder="Enter Your First Name" required><br>
                    <input type="text" name="last_name" placeholder="Enter Your Last Name" required><br>
                    <input type="email" name="email" placeholder="Enter Your Email" required><br>
                    <input type="text" name="phone" placeholder="Enter Your Number"><br>
                    <input type="text" name="address" placeholder="Enter Your Address"><br>
                    <button type="submit">Submit</button>
                </form>
            </div>
        </div>

        <div class="letter">
            <div class="sign">
                <h2>Sign Up for NewsLetter</h2>
                <p>Lorem ipsum dolor sit, amet consectetur Special Offer</p>
            </div>
            <div class="inp">
                <form action="backend/newsletter.php" method="POST">
                    <input type="email" name="email" placeholder="Enter Email Address" required>
                    <button type="submit">Sign Up</button>
                </form>
            </div>
        </div>

        <!-- Footer -->
        <footer class="site-footer">
            <div class="footer-main">
                <div class="footer-brand">
                    <a class="footer-logo" href="#" onclick="window.location.reload(); return false;">Trends<span>.</span></a>
                    <p>Find your style. Explore the latest looks and everyday essentials with Trends.</p>
                    <div class="footer-socials" aria-label="Developer links">
                        <a href="https://github.com/BibekJoshi50" target="_blank" rel="noopener noreferrer" aria-label="GitHub"><i class="fa-brands fa-github"></i></a>
                        <a href="https://bibekjoshi50.com.np" target="_blank" rel="noopener noreferrer" aria-label="Bibek Joshi portfolio"><i class="fa-solid fa-globe"></i></a>
                    </div>
                </div>
                <div class="footer-column">
                    <h3>Explore</h3>
                    <a href="#" onclick="home(); return false;">Home</a>
                    <a href="#" onclick="shop(); return false;">Shop</a>
                    <a href="#" onclick="blog(); return false;">Fashion Blog</a>
                </div>
                <div class="footer-column">
                    <h3>Discover</h3>
                    <a href="#" onclick="about(); return false;">About Trends</a>
                    <a href="#" onclick="contact(); return false;">Contact</a>
                    <a href="#" onclick="window.scrollTo({top:0,behavior:'smooth'}); return false;">Back to top</a>
                </div>
                <div class="footer-column footer-note">
                    <h3>Stay in style</h3>
                    <p>Fresh looks, new arrivals and style inspiration — all in one place.</p>
                    <span class="footer-highlight"><i class="fa-solid fa-bag-shopping"></i> Your style, your Trends.</span>
                </div>
            </div>
            <div class="footer-bottom">
                <p>© <span id="footerYear"></span> Trends. All rights reserved.</p>
                <p>Designed &amp; Developed by <a href="https://bibekjoshi50.com.np" target="_blank" rel="noopener noreferrer">Bibek Joshi</a></p>
            </div>
        </footer>


    </div>
    <script src="index.js"></script>
</body>

</html>