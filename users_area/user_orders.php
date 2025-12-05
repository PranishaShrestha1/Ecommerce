<?php
require '../sendmail.php'; 
include('../includes/connect.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders</title>
</head>
<body>
    <?php
    $username = $_SESSION['username'];
    $get_user = "SELECT * FROM user_table WHERE username='$username'";
    $result = mysqli_query($con, $get_user);
    $row_fetch = mysqli_fetch_assoc($result);
    $user_id = $row_fetch['user_id'];
    ?>
    <h3 class="text-success">All my orders</h3>
    <table class="table table-bordered mt-5">
        <thead class="bg-info">
            <tr>
                <th>S.no.</th>
                <th>Amount Due</th>
                <th>Types of Products</th>
                <th>Invoice Number</th>
                <th>Date</th>
                <th>Payment Mode</th> 
                <th>Status</th>
            </tr>
        </thead>
        <tbody class="bg-secondary text-light">
    <?php
    $get_order_details = "SELECT * FROM user_orders WHERE user_id=$user_id";
    $result_orders = mysqli_query($con, $get_order_details);
    $number = 1;
    while ($row_orders = mysqli_fetch_assoc($result_orders)) {
        $amount_due = $row_orders['amount_due'];
        $total_products = $row_orders['total_products'];
        $invoice_number = $row_orders['invoice_number'];
        $order_status = $row_orders['order_status'];
        $payment_mode = $row_orders['payment_mode']; 
        $order_date = $row_orders['order_date'];

        echo "<tr>
            <td>$number</td>
            <td>$amount_due</td>
            <td>$total_products</td>
            <td>$invoice_number</td>
            <td>$order_date</td>
            <td>$payment_mode</td>
            <td>$order_status</td>
        </tr>";

        $number++;
    }
    ?>
    </tbody>
    </table>
</body>
</html>