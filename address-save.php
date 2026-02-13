<?php
session_start();
$shipping_customer_id = $_SESSION['customer-id'];

$connection = mysqli_connect("localhost", "root", "", "cloth-mgt");

if (!$connection) {
    die("Connection Failed: " . mysqli_connect_error());
}

if (isset($_POST['save'])) {

    $shipping_pincode = $_POST['shipping_pincode'];
    $shipping_address = $_POST['shipping_address'];
    $shipping_phone_number = $_POST['shipping_phone_number'];
    $shipping_receiver_name = $_POST['shipping_receiver_name'];

    $query = mysqli_query($connection, "INSERT INTO `tbl_shipping`(`shipping_customer_id`, `shipping_pincode`, `shipping_address`, `shipping_phone_number`, `shipping_receiver_name`) VALUES ('$shipping_customer_id','$shipping_pincode','$shipping_address','$shipping_phone_number',' $shipping_receiver_name')");

    if ($query) {

        echo "<script> document.location = 'checkout.php' </script>";
    }
} else {
    echo "something went wrong";
}

?>