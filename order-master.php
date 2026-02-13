<?php
session_start();

$customer_id = $_SESSION['customer-id'];

$connection = mysqli_connect("localhost", "root", "", "cloth-mgt");

if (!$connection) {
    die("Connection Failed: " . mysqli_connect_error());
}

if (isset($_POST['save'])) {

    $master_status = $_POST['master_status'];
    $master_payament_status = $_POST['master_payament_status'];
    $master_payement_method = $_POST['master_payement_method'];

    $master_address = $_POST['master_address'];
    $master_pincode = $_POST['master_pincode'];

    $master_total = $_POST['master_total'];
    $master_total_qty = $_POST['master_total_qty'];

    $master_receiver_name = $_POST['master_reciever_name'];
    $master_phone_number = $_POST['master_phone_number'];

    $master_instrustions = $_POST['master_instrustions'];

    $query = mysqli_query($connection, "INSERT INTO `tbl_order_master`(`master_customer_id`, `master_address`, `master_pincode`, `master_status`, `master_payament_status`, `master_payement_method`, `master_total`, `master_total_qty`, `master_receiver_name`, `master_phone_number`, `master_instrustions`) VALUES ('$customer_id','$master_address','$master_pincode','$master_status','$master_payament_status','$master_payement_method','$master_total','$master_total_qty','$master_receiver_name','$master_phone_number','$master_instrustions')");

    //   Child Insert 

    $master_query = "SELECT * FROM `tbl_order_master`";

    $return_master = mysqli_query($connection, $master_query);

    while ($row = mysqli_fetch_assoc($return_master)) {

        $master_id = $row['master_id'];
    }


    $cart_sql = mysqli_query($connection, "SELECT * FROM `tbl_cart` WHERE `cart_customer_id`=$customer_id");


    while ($cart_select = mysqli_fetch_assoc($cart_sql)) {

        $child_product_id = $cart_select['cart_product_id'];
        $child_cart_price = $cart_select['cart_price'];
        $child_cart_qty = $cart_select['cart_qty'];
        $child_cart_total = $cart_select['cart_total'];

        $child_query = mysqli_query($connection, "INSERT INTO `tbl_child_master`(`child_master_id`,`child_customer_id`, `child_product_id`, `child_cart_price`, `child_cart_qty`, `child_cart_total`) VALUES ('$master_id','$customer_id','$child_product_id','$child_cart_price','$child_cart_qty','$child_cart_total')");
    }

    $delete = mysqli_query($connection, "DELETE FROM `tbl_cart` WHERE `cart_customer_id`=$customer_id");


    if ($query) {

        echo "<script> alert('Place Order Successfully !!') </script>";
        echo "<script> document.location = 'checkout.php' </script>";
    }
} else {

    echo "Something Went Wrong";
}
