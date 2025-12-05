<h3 class="text-center text-success">All Payments</h3>
<table class="table table-bordered mt-5">
    <thead class="bg-info">
    <?php
    $get_payments = "Select * from `user_payments`";
    $result = mysqli_query($con, $get_payments);
    $row_count = mysqli_num_rows($result);

    if ($row_count == 0) {
        echo "<h2 class='text-danger text-center mt-5'>No payments received yet</h2>";
    } else {
        echo "<tr>
                <th>S.No</th>
                <th>Invoice Number</th>
                <th>Amount</th>
                <th>Payment Mode</th>
                <th>Order Date</th>
                <th>Delete</th>
            </tr>
        </thead>
        <tbody class='bg-secondary'>";
        $number = 0;
        while ($row_data = mysqli_fetch_assoc($result)) {
            $payment_id = $row_data['payment_id'];
            $amount = $row_data['amount'];
            $invoice_number = $row_data['invoice_number'];
            $payment_mode = $row_data['payment_mode'];
            $date = $row_data['date'];
            $number++;
    ?>
            <tr class="text-center">
                <td><?php echo $number; ?></td>
                <td><?php echo $invoice_number; ?></td>
                <td><?php echo $amount; ?></td>
                <td><?php echo $payment_mode; ?></td>
                <td><?php echo $date; ?></td>
                <td>
                    <!-- Unique modal ID -->
                    <a href="#" data-toggle="modal" data-target="#modal<?php echo $payment_id; ?>">
                        <i class='fa-solid fa-trash'></i>
                    </a>
                    <!-- Modal for this specific payment -->
                    <div class="modal fade" id="modal<?php echo $payment_id; ?>" tabindex="-1" role="dialog" aria-labelledby="modalLabel<?php echo $payment_id; ?>" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-body">
                                    <h4>Are you sure you want to delete this?</h4>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                                        <a href="./index.php?list_payments" class='text-light text-decoration-none'>No</a>
                                    </button>
                                    <button type="button" class="btn btn-primary">
                                        <a href='index.php?delete_payment=<?php echo $payment_id; ?>' class='text-light text-decoration-none'>Yes</a>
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
