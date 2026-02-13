<?php
session_start();
$customer_id = $_SESSION['customer-id'];

$connection = mysqli_connect("localhost", "root", "", "cloth-mgt");

if (mysqli_connect_errno()) {

    echo "Connection Fail" . mysqli_connect_errno();
}

if (isset($_POST['add_cart'])) {
    $cart_customer_id = $_SESSION['customer-id'];   

    $cart_product_id = $_POST['cart_product_id'];
    $cart_price = (float) $_POST['cart_price'];
    $cart_qty = (int) 1;

    $cart_total = $cart_qty * $cart_price;

    $query = mysqli_query($connection, "INSERT INTO `tbl_cart`(`cart_customer_id`, `cart_product_id`, `cart_price`, `cart_qty`, `cart_total`) VALUES (' $cart_customer_id',' $cart_product_id',' $cart_price','$cart_qty',' $cart_total')");

    if ($query) {

        echo "<script> document.location = 'shopping-cart.php' </script>";

    }
} else {
    echo "Something Went Wrong";
}

?>