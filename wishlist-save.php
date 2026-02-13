<?php
session_start();
if (!isset($_SESSION['customer-id'])) {
    echo "<script> document.location = 'login.php' </script>";
    exit;
}

$connection = mysqli_connect("localhost", "root", "", "cloth-mgt");

if (mysqli_connect_errno()) {

    echo "Connection Fail" . mysqli_connect_errno();
}

if (isset($_POST['save'])) {

    $customer_id = $_SESSION['customer-id'];

    $product_id = $_POST['product_id'];

    $query = mysqli_query($connection, "INSERT INTO `tbl_wishlist`(`customer_id`, `product_id`) VALUES ('$customer_id','$product_id')");

    if ($query) {

        echo "<script> document.location = 'wishlist.php' </script> ";
    }

} else {
    echo "Something Went Wrong";
}

?>