<?php
$connection = mysqli_connect("localhost", "root", "", "cloth-mgt");

if (!$connection) {
    die("Connection Failed: " . mysqli_connect_error());
}
$did = $_GET['did'];
$query = "DELETE FROM `tbl_cart` WHERE `cart_id`=$did";
$delete = mysqli_query($connection, $query);

if ($delete) {

    echo "<script> alert(' Delete Data Successfully ') </script> ";

    echo "<script> document.location = 'checkout.php' </script> ";

}
?>