<?php
session_start();
$shipping_customer_id = $_SESSION['customer-id'];

$connection = mysqli_connect("localhost", "root", "", "cloth-mgt");

if (!$connection) {
    die("Connection Failed: " . mysqli_connect_error());
}

if (isset($_POST['save'])) {
    $eid = $_POST['eid'];
    $shipping_pincode = $_POST['shipping_pincode'];
    $shipping_address = $_POST['shipping_address'];
    $shipping_phone_number = $_POST['shipping_phone_number'];
    $shipping_receiver_name = $_POST['shipping_receiver_name'];

    $query = mysqli_query($connection, "UPDATE `tbl_shipping` SET`shipping_pincode`='$shipping_pincode',`shipping_address`='$shipping_address',`shipping_phone_number`='$shipping_phone_number',`shipping_receiver_name`='$shipping_receiver_name' WHERE `shipping_id`=$eid");

    if ($query) {

        echo "<script> alert('Update Data Successfully !!') </script>";
        echo "<script> document.location = 'checkout.php' </script>";
    }
} else {
    echo "something went wrong";
}

?>