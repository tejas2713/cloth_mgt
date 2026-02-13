<?php
$connection = mysqli_connect("localhost", "root", "", "cloth-mgt");

if (!$connection) {
    die("Connection Failed: " . mysqli_connect_error());
}
$did = $_GET['did'];
$query = "DELETE FROM `tbl_shipping` WHERE `shipping_id`=$did";
$ret = mysqli_query($connection, $query);

if ($ret) {

    echo "<script> alert(' Delete Address Successfully ') </script> ";

    echo "<script> document.location = 'checkout.php' </script> ";

}
?>