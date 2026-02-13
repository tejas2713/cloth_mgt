<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <?php include 'heading-link.php' ?>
</head>

<body>
    <?php include 'header.php' ?>
    <div class="container mt-5">
        <div class="card shadow-lg p-4 rounded-4">
            <h4 class="mb-4 text-primary">
                <i class="fa-solid fa-pen-to-square"></i> Edit Shipping Address
            </h4>

            <?php
            $connection = mysqli_connect("localhost", "root", "", "cloth-mgt");

            if (!$connection) {
                die("Connection Failed: " . mysqli_connect_error());
            }
            $eid = $_GET['eid'];
            $query = "SELECT * FROM `tbl_shipping` WHERE `shipping_id`=$eid";
            $ret = mysqli_query($connection, $query);

            while ($row = mysqli_fetch_assoc($ret)) {
                ?>

                <form action="edit-save-address.php" method="post" class="p-2">

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Pincode</label>
                        <input type="hidden" name="eid" id="" value="<?php echo $row['shipping_id'] ?>">
                        <div class="input-group shadow-sm">
                            <span class="input-group-text bg-light">
                                <i class="fa-solid fa-location-dot"></i>
                            </span>
                            <input type="text" class="form-control border-start-0" placeholder="Enter 6-digit Pincode"
                                name="shipping_pincode" value="<?php echo $row['shipping_pincode'] ?>">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Street Address</label>
                        <div class="input-group shadow-sm">
                            <span class="input-group-text bg-light">
                                <i class="fa-solid fa-road"></i>
                            </span>
                            <input type="text" class="form-control border-start-0" placeholder="House No, Building, Area"
                                name="shipping_address" value="<?php echo $row['shipping_address'] ?>">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Phone Number</label>
                        <div class="input-group shadow-sm">
                            <span class="input-group-text bg-light">
                                <i class="fa-solid fa-road"></i>
                            </span>
                            <input type="number" class="form-control border-start-0" placeholder="Enter Mobile No"
                                name="shipping_phone_number" value="<?php echo $row['shipping_phone_number'] ?>">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Receiver Name</label>
                        <div class="input-group shadow-sm">
                            <span class="input-group-text bg-light">
                                <i class="fa-solid fa-road"></i>
                            </span>
                            <input type="text" class="form-control border-start-0" placeholder="Enter Name"
                                name="shipping_receiver_name" value="<?php echo $row['shipping_receiver_name'] ?>">
                        </div>
                    </div>

                    <div class="modal-footer mt-5">
                        <!-- <button type="button" class="btn btn-secondary bg-light text-dark fw-bold"
                    data-bs-dismiss="modal">Cancel</button> -->

                        <button type="submit" name="save" class="btn btn-primary"
                            style="background-color: #0B5ED7; padding: 10px; font-weight: bold;">
                            Save Address
                        </button>
                    </div>

                </form>
            <?php } ?>
        </div>
    </div>
</body>

</html>