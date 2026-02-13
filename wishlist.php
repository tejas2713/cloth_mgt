<?php
session_start();
if (!isset($_SESSION['customer-id'])) {
    echo "<script>window.location='login.php';</script>";
    exit;
}

$customer_id = $_SESSION['customer-id'] ?? "";
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Wishlist</title>

    <style>
        body {
            background: #eef1f5;
            font-family: Arial, Helvetica, sans-serif;
        }

        .product__item__pic {
            height: 190px;
            border-radius: 10px;
            background-size: cover !important;
            background-position: center !important;
            background-repeat: no-repeat !important;
            background-color: #f8f8f8;
        }

        .product__item:hover .product__item__pic {
            background-size: cover !important;
        }

        /* Main Box */
        .wrapper {
            background: #fff;
            border-radius: 10px;
            padding: 32px;
        }

        /* Heading */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .header h4 {
            margin: 0;
            font-weight: 600;
            font-size: 24px;
        }

        .header span {
            font-size: 16px;
            color: #6c757d;
        }

        /* Table */
        .table {
            font-size: 16px;
        }

        .table thead th {
            background: #f8f9fb;
            font-weight: 600;
            padding: 16px;
        }

        .table td {
            padding: 20px 16px;
            vertical-align: middle;
        }

        /* Product */
        .product-box {
            display: flex;
            align-items: center;
            gap: 18px;
        }

        .product-box img {
            width: 90px;
            height: 90px;
            object-fit: contain;
            border: 1px solid #ddd;
            border-radius: 6px;
            padding: 6px;
        }

        .product-name {
            font-size: 17px;
            font-weight: 500;
        }

        .product-meta {
            font-size: 14px;
            color: #6c757d;
        }

        /* Price */
        .price {
            font-size: 18px;
            font-weight: 600;
        }

        /* Buttons */
        .btn {
            padding: 8px 16px;
            font-size: 15px;
        }
    </style>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

</head>

<body>

    <div class="container py-5">

        <div class="wrapper">

            <!-- Header -->
            <div class="header">
                <h4>My Wishlist</h4>
                <!-- <span>2 items saved</span> -->
            </div>

            <!-- Table -->
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th width="60">Id</th>
                        <th>Product</th>
                        <th width="150">Price</th>
                        <th width="260">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $connection = mysqli_connect("localhost", "root", "", "cloth-mgt");

                    $query = "SELECT * FROM tbl_wishlist 
          INNER JOIN product_table 
          ON tbl_wishlist.product_id = product_table.productId 
          WHERE tbl_wishlist.customer_id = $customer_id";

                    $ret = mysqli_query($connection, $query);
                    $count = 1;
                    // Error Baghnyasathi
                    
                    if (!$ret) {
                        die("SQL ERROR: " . mysqli_error($connection));
                    }

                    while ($row = mysqli_fetch_assoc($ret)) { ?>
                        <tr>
                            <td><?php echo $count++; ?></td>

                            <td>
                                <div class="product-box">
                                    <img src="http://localhost/cloth-mgt/Modernize-1.0.0/upload-image/<?php echo $row['product_image']; ?>"
                                        alt="">

                                    <div>
                                        <div class="product-name"><?php echo $row['product_Name']; ?></div>
                                        <div class="product-meta">Black • Size L</div>
                                    </div>
                                </div>
                            </td>

                            <td class="price">₹<?php echo $row['product_rate']; ?></td>

                            <td>
                                <!-- <button class="btn btn-dark">Move to Cart</button> -->
                                <a href="delete-wishlist.php?did=<?php echo ($row['wishlist_id']) ?>"> <button
                                        class="btn btn-outline-danger ms-2">Remove</button></a>
                            </td>
                        </tr>

                    <?php } ?>
                </tbody>
            </table>

        </div>

    </div>

</body>

</html>