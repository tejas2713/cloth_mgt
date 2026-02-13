<?php
session_start();
if (!isset($_SESSION['customer-id'])) {
    echo "<script> document.location = 'login.php' </script>";
    exit;
}
$customer_id = $_SESSION['customer-id'];
?>
<!DOCTYPE html>
<html lang="zxx">

<head>
    <?php include 'heading-link.php' ?>
    <?php include 'header.php' ?>

    <style>
        .address-box {
            border: 1px solid #e5e7eb;
            padding: 16px;
            border-radius: 12px;
            margin-bottom: 12px;
            transition: all 0.3s ease;
            cursor: pointer;
            background: #fff;
            position: relative;
        }

        .address-box:hover {
            border-color: #0d6efd;
            background: #f1f6ff;
            transform: translateY(-2px);
        }

        .address-actions {
            position: absolute;
            top: 10px;
            right: 12px;
        }

        .address-actions i {
            margin-left: 10px;
            cursor: pointer;
            font-size: 16px;
            transition: 0.2s;
        }

        .address-actions i:hover {
            transform: scale(1.2);
        }

        .edit-icon {
            color: #0d6efd;
        }

        .delete-icon {
            color: #dc3545;
        }

        .address-text {
            margin-left: 30px;
            color: #374151;
            line-height: 1.7;
            font-size: 14px;
        }

        .address-box {
            border: 1px solid #e5e7eb;
            padding: 16px;
            border-radius: 12px;
            margin-bottom: 12px;
            transition: all 0.3s ease;
            cursor: pointer;
            background: #fff;
        }

        .address-box:hover {
            border-color: #0d6efd;
            background: #f1f6ff;
            transform: translateY(-2px);
        }

        .address-box input[type="radio"] {
            transform: scale(1.3);
            margin-right: 10px;
        }

        .address-text {
            margin-left: 30px;
            color: #374151;
            line-height: 1.7;
            font-size: 14px;
        }

        .address-box.selected {
            border-color: #0d6efd;
            background: #e7f0ff;
            box-shadow: 0 0 0 2px rgba(13, 110, 253, 0.15);
        }

        .address-box {
            border: 1px solid #ddd;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 15px;
            transition: 0.3s;
            cursor: pointer;
        }

        .address-box:hover {
            border-color: #007bff;
            background-color: #f8f9ff;
        }

        .address-box input[type="radio"] {
            margin-right: 10px;
            transform: scale(1.2);
        }

        .address-text {
            margin-left: 25px;
            color: #444;
            line-height: 1.6;
        }

        .deliver-btn {
            background: #007bff;
            color: white;
            padding: 12px 25px;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
        }

        .deliver-btn:hover {
            background: #0056b3;
        }

        .summary-box {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .summary-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 0;
            border-bottom: 1px dashed #ddd;
            font-size: 15px;
        }

        .summary-item:last-child {
            border-bottom: none;
        }

        .amount input {
            border: none;
            background: transparent;
            width: 60px;
            text-align: right;
            font-weight: 600;
        }

        .free {
            color: #198754;
            font-weight: 600;
        }

        .form-control {
            border-radius: 6px;
            padding: 10px;
        }

        .input-group-text {
            border-radius: 6px 0 0 6px;
        }

        .input-group {
            border-radius: 6px;
            overflow: hidden;
        }

        label {
            margin-bottom: 5px;
        }

        .table {
            background: #fff;
            border-radius: 10px;
            overflow: hidden;
        }

        .cart-img img {
            width: 90px;
            height: 90px;
            object-fit: cover;
            border-radius: 8px;
        }

        .table thead {
            background: #f8f9fa;
            font-weight: 600;
        }

        .table th {
            padding: 15px;
            font-size: 14px;
            color: #333;
        }

        .table td {
            padding: 15px;
            vertical-align: middle;
        }

        .table tbody tr {
            transition: 0.3s ease;
        }

        .table tbody tr:hover {
            background: #f1f3f5;
        }

        .cart-img img {
            border-radius: 8px;
            transition: 0.3s;
        }

        .cart-img img:hover {
            transform: scale(1.05);
        }

        .qty-box {
            background: #f8f9fa;
            padding: 5px 10px;
            border-radius: 6px;
            display: inline-block;
        }

        .price-text {
            font-weight: bold;
            color: #198754;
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

            // var cartqty = document.getElementById("cartqty").value;
            // var carttotal = document.getElementById("carttotal").value;

        }
        window.onload = checkvalue;
    </script>

    <script>
        function submitform(name, address, Pincode, mob) {

            document.getElementById("master_receiver_name").value = name;
            document.getElementById("Address").value = address;
            document.getElementById("Pincode").value = Pincode;
            document.getElementById("mob").value = mob;


        }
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
                        <a href="shopping-cart.php"><img src="img/icon/cart.png" alt=""> <span>0</span></a>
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
                        <h4 style="font-size: 35px; font-weight: bold;">Checkout Page</h4>
                        <div class="breadcrumb__links">
                            <b><a href="./index.php">Home</a></b>
                            <b> <a href="./shop.php">Checkout Page</a></b>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Breadcrumb Section End -->

    <!-- Checkout Section Begin -->
    <section class="checkout spad">
        <div class="container-fluid">
            <div class="container">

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

                <div class="name" style="font-size: 30px;">
                    <i class="fa-solid fa-cart-shopping"></i>
                    <b>Your Shopping Cart (<?php echo $total_qty; ?>) items</b>
                </div>



                <div class="table-responsive py-5">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Image</th>
                                <th>Product Name</th>
                                <th class="text-center">Quantity</th>
                                <th class="text-center">Rate</th>
                                <th class="text-center">Total</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>

                            <?php
                            $ret = mysqli_query($connection, $query);
                            $count = 0;
                            while ($row = mysqli_fetch_assoc($ret)) {
                                $count++;
                            ?>
                                <tr>
                                    <td class="cart-img">
                                        <img src="http://localhost/cloth-mgt/Modernize-1.0.0/upload-image/<?php echo $row['product_image']; ?>"
                                            width="70" height="70">
                                    </td>

                                    <td><?php echo $row['product_Name']; ?></td>

                                    <td class="text-center">

                                        <form action="update-cart.php" method="post" class="d-flex">

                                            <input type="submit" name="cart_no" id="" value="-" class="btn btn-danger "
                                                onclick="document.getElementById('cartqty<?= $count ?>').value = parseInt(document.getElementById('cartqty<?= $count ?>').value)-1 "
                                                oninput="checkvalue()">

                                            <input type="hidden" name="cart_id" value="<?php echo $row['cart_id']; ?>">

                                            <input type="text" name="qty" class="form-control text-center qty w-50"
                                                value="<?php echo $row['cart_qty']; ?>" min="1" id="cartqty<?= $count ?>"
                                                oninput="checkvalue()">

                                            <input type="submit" name="cart_no" id="" value="+" class="btn btn-success"
                                                onclick="document.getElementById('cartqty<?= $count ?>').value = parseInt(document.getElementById('cartqty<?= $count ?>').value)+1 "
                                                oninput="checkvalue()">

                                            <input type="hidden" class="rate" name="cartprice" value="<?php echo $row['cart_price']; ?>">
                                        </form>

                                    </td>

                                    <td class="text-center">

                                        <span class="cart-price">₹<?php echo $row['cart_price']; ?></span>
                                    </td>

                                    <td class="text-center">
                                        <input type="text" class="form-control text-center total"
                                            value="<?php echo $row['cart_total']; ?>" id="carttotal" readonly>
                                    </td>

                                    <td>
                                        <a href="delete-checkout.php?did=<?php echo ($row['cart_id']) ?>"> <button
                                                class="btn btn-danger btn-sm">X</button></a>
                                    </td>
                                </tr>

                            <?php } ?>

                        </tbody>
                    </table>
                </div>

                <div class="row mt-4">

                    <!-- Shipping Address -->
                    <div class="col-lg-7 col-md-12 col-sm-12 mb-4">
                        <div class="card p-4 shadow-sm">
                            <div class="address" style="font-size: 20px; font-weight: bold;">
                                <i class="fa-solid fa-location-dot"></i>
                                <b> Shipping Address</b>
                            </div>

                            <div class="add mt-3">
                                <b style="font-weight: bold; font-size: 18px;">Select Delivery Address</b>

                                <?php
                                $shippinquery = "SELECT * FROM `tbl_shipping`";
                                $retShiping = mysqli_query($connection, $shippinquery);

                                while ($row = mysqli_fetch_assoc($retShiping)) {
                                ?>

                                    <div class="address-box">

                                        <div class="address-actions">
                                            <a href="edit-address.php?eid=<?php echo ($row['shipping_id']) ?>"><i
                                                    class="fa-solid fa-pen-to-square edit-icon"></i></a>

                                            <a href="delete-address.php?did=<?php echo ($row['shipping_id']) ?>"> <i
                                                    class="fa-solid fa-trash delete-icon"></i></a>
                                        </div>

                                        <label class="w-100">
                                            <input type="radio" name="address" onclick="submitform('<?php echo $row['shipping_receiver_name'] ?>',
                                                  '<?php echo $row['shipping_address'] ?>',
                                                  '<?php echo $row['shipping_pincode'] ?>',
                                                  '<?php echo $row['shipping_phone_number'] ?>')">

                                            <div class="address-text">
                                                <strong><?php echo $row['shipping_receiver_name'] ?></strong><br>
                                                <?php echo $row['shipping_address'] ?><br>
                                                📍 <?php echo $row['shipping_pincode'] ?><br>
                                                📞 <?php echo $row['shipping_phone_number'] ?>
                                            </div>
                                        </label>
                                    </div>

                                <?php } ?>









                                <!-- Button trigger modal -->
                                <button class="btn btn-outline-primary mt-2" data-bs-toggle="modal"
                                    data-bs-target="#exampleModal">
                                    <i class="fa-solid fa-plus"></i> Manage Shipping Address
                                </button>

                                <!-- Modal -->
                                <div class="modal fade" id="exampleModal" tabindex="-1"
                                    aria-labelledby="exampleModalLabel" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <b class="modal-title fs-5" id="exampleModalLabel">Add New Address</b>
                                                <button type="button" class="btn btn-light" class="btn-close"
                                                    data-bs-dismiss="modal" aria-label="Close"> <i
                                                        class="fa-solid fa-xmark"></i>
                                                </button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="modal-body">

                                                    <form action="address-save.php" method="post" class="p-2">

                                                        <div class="mb-3">
                                                            <label class="form-label fw-semibold">Pincode</label>
                                                            <div class="input-group shadow-sm">
                                                                <span class="input-group-text bg-light">
                                                                    <i class="fa-solid fa-location-dot"></i>
                                                                </span>
                                                                <input type="text" class="form-control border-start-0"
                                                                    placeholder="Enter 6-digit Pincode"
                                                                    name="shipping_pincode">
                                                            </div>
                                                        </div>

                                                        <div class="mb-3">
                                                            <label class="form-label fw-semibold">Street Address</label>
                                                            <div class="input-group shadow-sm">
                                                                <span class="input-group-text bg-light">
                                                                    <i class="fa-solid fa-road"></i>
                                                                </span>
                                                                <input type="text" class="form-control border-start-0"
                                                                    placeholder="House No, Building, Area"
                                                                    name="shipping_address">
                                                            </div>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label fw-semibold">Phone Number</label>
                                                            <div class="input-group shadow-sm">
                                                                <span class="input-group-text bg-light">
                                                                    <i class="fa-solid fa-road"></i>
                                                                </span>
                                                                <input type="number" class="form-control border-start-0"
                                                                    placeholder="Enter Mobile No"
                                                                    name="shipping_phone_number">
                                                            </div>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label fw-semibold">Receiver Name</label>
                                                            <div class="input-group shadow-sm">
                                                                <span class="input-group-text bg-light">
                                                                    <i class="fa-solid fa-road"></i>
                                                                </span>
                                                                <input type="text" class="form-control border-start-0"
                                                                    placeholder="Enter Name"
                                                                    name="shipping_receiver_name">
                                                            </div>
                                                        </div>

                                                        <div class="modal-footer mt-5">
                                                            <button type="button"
                                                                class="btn btn-secondary bg-light text-dark fw-bold"
                                                                data-bs-dismiss="modal">Cancel</button>

                                                            <button type="submit" name="save" class="btn btn-primary"
                                                                style="background-color: #0B5ED7; padding: 10px; font-weight: bold;">
                                                                Save Address
                                                            </button>
                                                        </div>

                                                    </form>


                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Order Summary -->
                    <div class="col-lg-5 col-md-12 col-sm-12">
                        <form action="order-master.php" method="post">
                            <div class="card p-4 shadow-sm">
                                <h5 class="text-center fs-1"><b>Order Summary</b></h5>
                                <hr>

                                <ul class="summary-box">
                                    <li class="summary-item">
                                        <span>Subtotal</span>
                                        <span class="amount">₹ <input id="subtotal" name="master_total" value="0"
                                                readonly></span>
                                    </li>

                                    <li class="summary-item">
                                        <span>Shipping</span>
                                        <span class="amount free">Free</span>
                                    </li>

                                    <li class="summary-item total">
                                        <span class="h3 font-weight-bold">Grand Total</span>
                                        <span><span class="h3 font-weight-bold" id="grandTotal"></span></span>
                                    </li>

                                    <li class="summary-item total">
                                        <span>Receiver Name</span>
                                        <span>
                                            <input type="text" id="master_receiver_name" name="master_reciever_name"
                                                readonly style="border: none;text-align: right">
                                        </span>
                                    </li>

                                    <li class="summary-item total">
                                        <span> Address</span>
                                        <input type="text" id="Address" name="master_address" readonly
                                            style="border: none;text-align: right">
                                    </li>

                                    <li class="summary-item total">
                                        <span> Pincode</span>
                                        <input type="text" id="Pincode" name="master_pincode" readonly
                                            style="border: none;text-align: right">
                                    </li>

                                    <li class="summary-item total">
                                        <span> Mob No</span>
                                        <input type="text" id="mob" name="master_phone_number" readonly
                                            style="border: none;text-align: right">
                                    </li>

                                    <li class="summary-item">
                                        <span>Optional Instructions</span>
                                        <input type="text" id="optional" name="master_instrustions"
                                            placeholder="Eg: Call before delivery"
                                            style="text-align:right;border:1px solid #4d92db;border-radius:8px;padding:6px 8px;">
                                    </li>

                                </ul>
                                <?php

                                $ret = mysqli_query($connection, $query);

                                ?>


                                <input type="hidden" name="master_status" id="" value="1">

                                <input type="hidden" name="master_total_qty" id="" value="<?= $total_qty; ?>">

                                <input type="hidden" name="master_payament_status" id="" value="1">

                                <input type="hidden" name="master_payement_method" id="" value="1">


                                <button type="submit" name="save" class="btn btn-success w-100 mt-3">
                                    Place Order
                                </button>

                            </div>
                        </form>
                    </div>

                </div>
            </div>
        </div>
    </section>
    <!-- Checkout Section End -->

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
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>