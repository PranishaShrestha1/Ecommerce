<?php 
include('../includes/connect.php'); 

// Handle individual update
if (isset($_POST['update_status'])) { 
    $order_id = $_POST['id']; 
    $new_status = $_POST['order_status']; 

    $fetch_order_query = "SELECT order_status, user_id, amount_due, invoice_number FROM user_orders WHERE id = '$order_id'";
    $order_result = mysqli_query($con, $fetch_order_query);
    $order_data = mysqli_fetch_assoc($order_result);

    $current_status = trim($order_data['order_status']); 
    $user_id = $order_data['user_id'];
    $amount_due = $order_data['amount_due'];
    $invoice_number = $order_data['invoice_number'];

    $update_query = "UPDATE user_orders SET order_status = '$new_status' WHERE id = '$order_id'"; 
    $run_update = mysqli_query($con, $update_query);

    if ($run_update && strtolower($new_status) === 'paid') {
        $update_pending_query = "UPDATE order_pending SET order_status = 'Paid' WHERE order_id = '$order_id'";
        mysqli_query($con, $update_pending_query);
    }

    if ($run_update && strtolower($current_status) === 'pending' && strtolower($new_status) === 'paid') {
        $insert_payment_query = "INSERT INTO user_payments (order_id, invoice_number, amount, payment_mode, date) 
                                 VALUES ('$order_id', '$invoice_number', '$amount_due', 'Cash on Delivery', NOW())";
        mysqli_query($con, $insert_payment_query);
    }

    if ($run_update) { 
        echo "<script>window.location.href='index.php?list_orders';</script>"; 
    } 
} 
?> 

<h3 class="text-center text-success">All Orders</h3> 

<table class="table table-bordered mt-5"> 
    <thead class="bg-info"> 
        <?php 
        $get_orders = "SELECT * FROM user_orders"; 
        $result = mysqli_query($con, $get_orders); 
        $row_count = mysqli_num_rows($result); 

        if ($row_count == 0) { 
            echo "<h2 class='text-danger text-center mt-5'>No orders yet</h2>"; 
        } else { 
            echo "<tr> 
                <th>S.No</th> 
                <th>Due Amount</th> 
                <th>Invoice Number</th> 
                <th>Types of product</th> 
                <th>Order Date</th> 
                <th>Status</th> 
                <th>Actions</th> 
            </tr> 
            </thead> 
            <tbody class='bg-secondary'>"; 

            $number = 0; 
            while ($row_data = mysqli_fetch_assoc($result)) { 
                $order_id = $row_data['id'];  // use "id" instead of "order_id"
                $amount_due = $row_data['amount_due']; 
                $invoice_number = $row_data['invoice_number']; 
                $total_products = $row_data['total_products']; 
                $order_date = $row_data['order_date']; 
                $order_status = trim($row_data['order_status']); 
                $number++; 
        ?> 
        <tr class="text-center"> 
            <td><?php echo $number; ?></td> 
            <td><?php echo $amount_due; ?></td> 
            <td><?php echo $invoice_number; ?></td> 
            <td><?php echo $total_products; ?></td> 
            <td><?php echo $order_date; ?></td> 
            <td>
                <?php if (strtolower($order_status) === 'pending') { ?>
                    <form method="post" style="display:inline;">
                        <input type="hidden" name="id" value="<?php echo $order_id; ?>"> 
                        <select name="order_status" class="form-control d-inline w-auto"> 
                            <option value="Pending" selected>Pending</option> 
                            <option value="Paid">Paid</option> 
                        </select> 
                        <button type="submit" name="update_status" class="btn btn-primary">Update</button> 
                    </form>
                <?php } else { ?>
                    <span class="text-success font-weight-bold"><?php echo htmlspecialchars($order_status); ?></span>
                <?php } ?>
            </td> 
            <td> 
                <a href="#" data-toggle="modal" data-target="#modal<?php echo $order_id; ?>"> 
                    <i class='fa-solid fa-trash text-danger'></i> 
                </a> 
                <div class="modal fade" id="modal<?php echo $order_id; ?>" tabindex="-1" role="dialog" aria-labelledby="modalLabel<?php echo $order_id; ?>" aria-hidden="true"> 
                    <div class="modal-dialog" role="document"> 
                        <div class="modal-content"> 
                            <div class="modal-body"> 
                                <h4>Are you sure you want to delete this?</h4> 
                            </div> 
                            <div class="modal-footer"> 
                                <button type="button" class="btn btn-secondary" data-dismiss="modal"> 
                                    <a href="./index.php?list_orders" class='text-light text-decoration-none'>No</a> 
                                </button> 
                                <button type="button" class="btn btn-primary"> 
                                    <a href='index.php?delete_orders=<?php echo $order_id; ?>' class='text-light text-decoration-none'>Yes</a> 
                                </button> 
                            </div> 
                        </div> 
                    </div> 
                </div> 
            </td> 
        </tr> 
        <?php 
            } 
        } 
        ?> 
    </tbody> 
</table>
