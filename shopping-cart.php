<?php
session_start();
$customer_id = $_SESSION['customer-id'];
// if (!isset($_SESSION['customer-id'])) {
//     echo "<script> document.location = 'login.php' </script>";
//     exit;
// }
?>
<!DOCTYPE html>
<html lang="zxx">

<head>
    <?php include 'heading-link.php' ?>
    <?php include 'header.php' ?>
    <style>
        /* row spacing */
        .cart-row td {
            vertical-align: middle;
            padding: 18px 12px;
        }

        /* cart total card */
        .premium-cart-total {
            background: #fff;
            border-radius: 14px;
            padding: 25px;
            box-shadow: 0 12px 35px rgba(0, 0, 0, 0.12);
        }

        .premium-cart-total h6 {
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 18px;
        }

        /* list */
        .summary-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .summary-list li {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 15px;
            margin-bottom: 14px;
        }

        .summary-list .amount {
            font-weight: 600;
        }

        /* subtotal input */
        .summary-list input {
            width: 80px;
            border: none;
            background: transparent;
            text-align: right;
            font-weight: 600;
            outline: none;
        }

        /* free shipping */
        .summary-list .free {
            color: #28a745;
            font-weight: 700;
        }

        /* divider */
        .summary-list .divider {
            height: 1px;
            background: #eee;
            margin: 10px 0;
        }

        /* grand total */
        .summary-list .grand {
            font-size: 18px;
            font-weight: 800;
        }

        /* checkout button */
        .checkout-btn {
            display: block;
            width: 100%;
            text-align: center;
            margin-top: 20px;
            padding: 14px 0;
            font-size: 15px;
            border-radius: 8px;
            background: #111;
            transition: all 0.3s ease;
        }

        .checkout-btn:hover {
            background: #e53637;
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(229, 54, 55, 0.35);
        }

        .total {
            background-image: linear-gradient(to right, transparent 0, transparent 12px);
        }

        /* product column */
        .product__cart__item {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .cart-img img {
            width: 90px;
            height: 110px;
            object-fit: cover;
            border-radius: 8px;
            box-shadow: 0 6px 14px rgba(0, 0, 0, 0.15);
        }

        .cart-text h6 {
            font-size: 15px;
            font-weight: 600;
            margin-bottom: 6px;
        }

        .cart-price {
            font-size: 14px;
            color: #888;
        }

        /* quantity input */
        .qty-input {
            width: 70px;
            padding: 6px;
            border-radius: 6px;
            border: 1px solid #ddd;
            font-weight: 500;
        }

        .qty-input:focus {
            outline: none;
            border-color: #e53637;
        }

        /* total price */
        .cart__price {
            font-size: 16px;
            font-weight: 600;
        }

        /* remove button */
        .cart__close {
            font-size: 18px;
            color: #ff4d4f;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .cart__close:hover {
            transform: scale(1.3);
        }

        .shopping__cart__table table {
            border-collapse: separate;
            border-spacing: 0 12px;
        }

        .shopping__cart__table thead th {
            font-size: 14px;
            text-transform: uppercase;
            color: #777;
        }

        .cart-row {
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08);
        }

        .cart-img img {
            background: #f9f9f9;
            padding: 4px;
        }

        .qty-input {
            text-align: center;
            background: #fafafa;
        }

        .cart__close {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: #ffecec;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .cart__total {
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        }

        .cart__total ul li {
            font-size: 15px;
        }

        .cart-text .cart-price {
            display: block;
            font-size: 14px;
            color: #777;
            margin-top: 4px;
        }
    </style>

    <script>
        function checkvalue() {

            let rate = document.querySelectorAll(".rate");
            let qty = document.querySelectorAll(".qty");
            let total = document.querySelectorAll(".total");


            var subtotal = 0;

            for (var i = 0; i < qty.length; i++) {
                let rowtotal = Number(rate[i].value) * Number(qty[i].value);
                total[i].value = rowtotal;

                subtotal += rowtotal;
            }
            document.getElementById("subtotal").value = subtotal;
            document.getElementById("grandTotal").innerText = subtotal;


        }
        window.addEventListener("load", function() {
            let loader = document.getElementById("preloder");
            if (loader) {
                loader.style.display = "none";
            }
        });

        window.onload = checkvalue;
    </script>
</head>

<body>
    <!-- Page Preloder -->
    <div id="preloder">
        <div class="loader"></div>
    </div>

    <!-- Offcanvas Menu Begin -->
    <div class="offcanvas-menu-overlay"></div>

    <!-- Offcanvas Menu End -->

    <!-- Header Section Begin -->
    <header class="header">

        <div class="container">
            <div class="row">
                <div class="col-lg-3 col-md-3">
                    <div class="header__logo">
                        <a href="./index.php"><img src="img/logo.png" alt=""></a>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6">
                    <nav class="header__menu mobile-menu">
                        <ul>
                            <li><a href="./index.php">Home</a></li>
                            <li class="active"><a href="./shop.php">Shop</a></li>
                            <li><a href="#">Pages</a>
                                <ul class="dropdown">
                                    <li><a href="./about.php">About Us</a></li>
                                    <li><a href="./shop-details.php">Shop Details</a></li>
                                    <li><a href="./shopping-cart.php">Shopping Cart</a></li>
                                    <li><a href="./checkout.php">Check Out</a></li>
                                    <li><a href="./blog-details.php">Blog Details</a></li>
                                </ul>
                            </li>
                            <li><a href="./blog.php">Blog</a></li>
                            <li><a href="./contact.php">Contacts</a></li>
                        </ul>
                    </nav>
                </div>
                <div class="col-lg-3 col-md-3">
                    <div class="header__nav__option">
                        <a href="#" class="search-switch"><img src="img/icon/search.png" alt=""></a>
                        <a href="#"><img src="img/icon/heart.png" alt=""></a>
                        <a href="#"><img src="img/icon/cart.png" alt=""> <span>0</span></a>
                        <div class="price">$0.00</div>
                    </div>
                </div>
            </div>
            <div class="canvas__open"><i class="fa fa-bars"></i></div>
        </div>
    </header>
    <!-- Header Section End -->

    <!-- Breadcrumb Section Begin -->
    <section class="breadcrumb-option">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="breadcrumb__text">
                        <h4>Shopping Cart</h4>
                        <div class="breadcrumb__links">
                            <a href="./index.php">Home</a>
                            <a href="./shop.php">Shop</a>
                            <span>Shopping Cart</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Breadcrumb Section End -->

    <!-- Shopping Cart Section Begin -->
    <section class="shopping-cart spad">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <div class="shopping__cart__table">
                        <table>
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Quantity</th>
                                    <th>Total</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $connection = mysqli_connect("localhost", "root", "", "cloth-mgt");

                                $query = "SELECT * FROM tbl_cart 
          INNER JOIN product_table 
          ON tbl_cart.cart_product_id = product_table.productId 
          WHERE tbl_cart.cart_customer_id = $customer_id";

                                $ret = mysqli_query($connection, $query);
                                $count = 0;

                                while ($row = mysqli_fetch_assoc($ret)) {
                                    $count++; ?>
                                    <tr class="cart-row">


                                        <!-- Product -->
                                        <td class="product__cart__item position-relative">

                                            <div class="cart-img position-relative">
                                                <img src="http://localhost/cloth-mgt/Modernize-1.0.0/upload-image/<?php echo $row['product_image']; ?>"
                                                    width="70" height="70" style="object-fit:cover;border-radius:6px;">

                                                <!-- Category Badge -->
                                                <span class="badge bg-dark text-white position-absolute"
                                                    style="top:1px; left:100px; z-index:9; font-size:11px;">
                                                    <?php echo $row['product_category_id']; ?>
                                                </span>
                                            </div>

                                            <div class="cart-text ms-3">
                                                <h6><?php echo $row['product_Name']; ?></h6>

                                                <span class="cart-price">₹<?php echo $row['cart_price']; ?></span>
                                            </div>

                                        </td>

                                        <!-- Quantity -->
                                        <td class="text-center">
                                            <form action="update-cart.php" method="post" class="d-flex">
                                                <input type="hidden" class="rate" name="cartRate" value="<?php echo $row['cart_price']; ?>">

                                                <input type="submit" name="cart_update" id="" value="-" class="btn btn-danger "
                                                    onclick="document.getElementById('cartqty<?= $count ?>').value = parseInt(document.getElementById('cartqty<?= $count ?>').value)-1 "
                                                    oninput="checkvalue()">

                                                <input type="hidden" name="cart_id" value="<?php echo $row['cart_id']; ?>">

                                                <input type="text" name="qty" class="form-control text-center qty w-50"
                                                    value="<?php echo $row['cart_qty']; ?>" min="1" id="cartqty<?= $count ?>"
                                                    oninput="checkvalue()">

                                                <input type="submit" name="cart_update" id="" value="+" class="btn btn-success"
                                                    onclick="document.getElementById('cartqty<?= $count ?>').value = parseInt(document.getElementById('cartqty<?= $count ?>').value)+1 "
                                                    oninput="checkvalue()">
                                            </form>

                                        </td>

                                        <!-- Total -->
                                        <td class="text-center">
                                            <input type="text" class="form-control text-center total"
                                                value="<?php echo $row['cart_total']; ?>" readonly>
                                        </td>
    
                                        <!-- Remove -->
                                        <td class="text-center">
                                            <a href="delete-cart.php?did=<?php echo $row['cart_id']; ?>"
                                                onclick="return confirm('Remove this item?')">
                                                <i class="fa-solid fa-trash text-danger"></i>
                                            </a>
                                        </td>

                                    </tr>

                                <?php } ?>

                                <?php
                                $connection = mysqli_connect("localhost", "root", "", "cloth-mgt");

                                $query = "SELECT * FROM tbl_cart 
          INNER JOIN product_table 
          ON tbl_cart.cart_product_id = product_table.productId 
          WHERE tbl_cart.cart_customer_id = $customer_id";

                                $ret = mysqli_query($connection, $query);
                                $total_qty = 0;

                                while ($row = mysqli_fetch_assoc($ret)) {
                                    $total_qty += $row['cart_qty'];
                                }
                                ?>


                            </tbody>
                            <div class="name" style="font-size: 30px;">
                                <i class="fa-solid fa-cart-shopping"></i>
                                <b>Your Shopping Cart (<?php echo $total_qty; ?>) items</b>
                            </div>



                        </table>
                    </div>
                    <div class="row">
                        <div class="col-lg-6 col-md-6 col-sm-6">
                            <div class="continue__btn">
                                <a href="#">Continue Shopping</a>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-6">
                            <div class="continue__btn update__btn">
                                <a href="#"><i class="fa fa-spinner"></i> Update cart</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="cart__discount">
                        <h6>Discount codes</h6>
                        <form action="#">
                            <input type="text" placeholder="Coupon code">
                            <button type="submit">Apply</button>
                        </form>
                    </div>
                    <div class="cart__total premium-cart-total">
                        <h6>Cart Summary</h6>

                        <ul class="summary-list">
                            <li>
                                <span>Subtotal</span>
                                <span class="amount">₹<input id="subtotal" value="0" readonly></span>
                            </li>
                            <li>
                                <span>Shipping</span>
                                <span class="amount free">Free</span>
                            </li>
                            <li class="divider"></li>
                            <li class="grand">
                                <span>Total</span>
                                <span class="amount">₹ <span id="grandTotal">0</span></span>
                            </li>
                        </ul>

                        <a href="checkout.php" class="primary-btn checkout-btn">
                            Proceed to Checkout
                        </a>
                    </div>


                </div>
            </div>
        </div>
    </section>
    <!-- Shopping Cart Section End -->

    <!-- Footer Section Begin -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-3 col-md-6 col-sm-6">
                    <div class="footer__about">
                        <div class="footer__logo">
                            <a href="#"><img src="img/footer-logo.png" alt=""></a>
                        </div>
                        <p>The customer is at the heart of our unique business model, which includes design.</p>
                        <a href="#"><img src="img/payment.png" alt=""></a>
                    </div>
                </div>
                <div class="col-lg-2 offset-lg-1 col-md-3 col-sm-6">
                    <div class="footer__widget">
                        <h6>Shopping</h6>
                        <ul>
                            <li><a href="#">Clothing Store</a></li>
                            <li><a href="#">Trending Shoes</a></li>
                            <li><a href="#">Accessories</a></li>
                            <li><a href="#">Sale</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-2 col-md-3 col-sm-6">
                    <div class="footer__widget">
                        <h6>Shopping</h6>
                        <ul>
                            <li><a href="#">Contact Us</a></li>
                            <li><a href="#">Payment Methods</a></li>
                            <li><a href="#">Delivary</a></li>
                            <li><a href="#">Return & Exchanges</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-3 offset-lg-1 col-md-6 col-sm-6">
                    <div class="footer__widget">
                        <h6>NewLetter</h6>
                        <div class="footer__newslatter">
                            <p>Be the first to know about new arrivals, look books, sales & promos!</p>
                            <form action="#">
                                <input type="text" placeholder="Your email">
                                <button type="submit"><span class="icon_mail_alt"></span></button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12 text-center">
                    <div class="footer__copyright__text">
                        <!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. -->
                        <p>Copyright ©
                            <script>
                                document.write(new Date().getFullYear());
                            </script>2020
                            All rights reserved | This template is made with <i class="fa fa-heart-o"
                                aria-hidden="true"></i> by <a href="https://colorlib.com" target="_blank">Colorlib</a>
                        </p>
                        <!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. -->
                    </div>
                </div>
            </div>
        </div>
    </footer>
    <!-- Footer Section End -->

    <!-- Search Begin -->
    <div class="search-model">
        <div class="h-100 d-flex align-items-center justify-content-center">
            <div class="search-close-switch">+</div>
            <form class="search-model-form">
                <input type="text" id="search-input" placeholder="Search here.....">
            </form>
        </div>
    </div>
    <!-- Search End -->

    <!-- Js Plugins -->
    <script src="js/jquery-3.3.1.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/jquery.nice-select.min.js"></script>
    <script src="js/jquery.nicescroll.min.js"></script>
    <script src="js/jquery.magnific-popup.min.js"></script>
    <script src="js/jquery.countdown.min.js"></script>
    <script src="js/jquery.slicknav.js"></script>
    <script src="js/mixitup.min.js"></script>
    <script src="js/owl.carousel.min.js"></script>
    <script src="js/main.js"></script>
</body>

</html>