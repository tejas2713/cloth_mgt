<?php
$connection = mysqli_connect("localhost", "root", "", "cloth-mgt");

if (!$connection) {
    die("Connection Failed: " . mysqli_connect_error());
}

if (isset($_POST['cart_update'])) {

    $cart_id = $_POST['cart_id'];
    $cart_qty = $_POST['qty'];
    $cart_total = $_POST['qty'] * $_POST['cartRate'];


    $query = "UPDATE tbl_cart SET cart_qty = '$cart_qty',cart_total='$cart_total' WHERE cart_id = '$cart_id'";
    $count = mysqli_query($connection, $query);

    if ($count) {

        echo "<script> document.location = 'shopping-cart.php' </script>";
    }
} else {
    echo " Something Went Wrong";
}

if (isset($_POST['cart_no'])) {

    $cart_id = $_POST['cart_id'];
    $cart_qty = $_POST['qty'];
    $carttotal = $_POST['qty'] * $_POST['cartprice'];


    $query = "UPDATE tbl_cart SET cart_qty = '$cart_qty',cart_total='$carttotal' WHERE cart_id = '$cart_id'";
    $count = mysqli_query($connection, $query);

    if ($count) {

        echo "<script> document.location = 'checkout.php' </script>";
    }
} else {
    echo " Something Went Wrong";
}
