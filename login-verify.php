<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>

    <?php

    $connection = mysqli_connect("localhost", "root", "", "cloth-mgt");

    if (mysqli_connect_errno()) {

        echo "Connection Fail" . mysqli_connect_errno();
    }

    if (isset($_POST['submit'])) {
        $email = $_POST['email'];
        $password = $_POST['password'];

        $query = mysqli_query($connection, "SELECT * FROM `customer-mgt` WHERE `password`='$password' AND `email`='$email'");

        if (mysqli_num_rows($query)) {

            $row = mysqli_fetch_array($query);

            $_SESSION['customer-id'] = $row['customer-id'];
            $_SESSION['customer-name'] = $row['customer-name'];

            echo " Login Successfully !!";
            echo "<script> document.location = 'index.php' </script> ";
        } else {
            echo "unsucessfully login";
            echo "<script> document.location = 'login.php' </script> ";
        }
    }

    ?>

</body>

</html>