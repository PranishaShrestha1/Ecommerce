<?php
session_start();
include('../includes/connect.php');
include('../functions/common_function.php');
include('../sendmail.php');

// Get the pidx from the URL
$pidx = $_GET['pidx'] ?? null;

if ($pidx) {
    $curl = curl_init();
    curl_setopt_array($curl, array(
        CURLOPT_URL => 'https://a.khalti.com/api/v2/epayment/lookup/',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_POSTFIELDS => json_encode(['pidx' => $pidx]),
        CURLOPT_HTTPHEADER => array(
            'Authorization: key 5b356a7a931b40a4aa8a010315059aef',
            'Content-Type: application/json',
        ),
    ));

    $response = curl_exec($curl);
    curl_close($curl);

    if ($response) {
        $responseArray = json_decode($response, true);
        if ($responseArray['status'] === 'Completed') {
            // Get user details for order creation
            $user_id = $_SESSION['user_id'] ?? null;
            $payment_mode = 'Khalti';  
            $status = 'Paid';  

            $total_price = 0;
            $invoice_number = mt_rand();
            $cart_query = "SELECT * FROM cart_details WHERE user_id='$user_id'";
            $cart_result = mysqli_query($con, $cart_query);
            $count_products = mysqli_num_rows($cart_result);

            $cart_products = [];

            while ($row = mysqli_fetch_array($cart_result)) {
                $product_id = $row['product_id'];
                $quantity = $row['quantity'];

                $product_query = "SELECT product_price, product_stock FROM products WHERE product_id='$product_id'";
                $product_result = mysqli_query($con, $product_query);

                if (mysqli_num_rows($product_result) > 0) {
                    $product_row = mysqli_fetch_array($product_result);
                    $product_price = $product_row['product_price'];
                    $current_stock = $product_row['product_stock'];

                    $new_stock = $current_stock - $quantity;
                    $update_stock_query = "UPDATE products SET product_stock='$new_stock' WHERE product_id='$product_id'";
                    mysqli_query($con, $update_stock_query);

                    $total_price += ($product_price * $quantity);
                    $cart_products[] = [
                        'product_id' => $product_id,
                        'quantity' => $quantity,
                        'price' => $product_price
                    ];
                }
            }

            // Insert into user_orders
            $insert_order = "INSERT INTO user_orders (user_id, amount_due, invoice_number,product_id,total_products, payment_mode, order_date, order_status) 
                             VALUES ('$user_id', '$total_price', '$invoice_number', '$product_id','$count_products', '$payment_mode', NOW(), '$status')";
            if (mysqli_query($con, $insert_order)) {
                $order_id = mysqli_insert_id($con);

                foreach ($cart_products as $product) {
                    $product_id = $product['product_id'];
                    $quantity = $product['quantity'];

                    // Insert into order_pending table
                    $insert_pending = "INSERT INTO order_pending (order_id, user_id, invoice_number, product_id, quantity, order_status, date) 
                                       VALUES ('$order_id','$user_id', '$invoice_number', '$product_id', '$quantity', '$status', NOW())";
                    mysqli_query($con, $insert_pending);
                }

                // Insert into user_payments
                $insert_payment = "INSERT INTO user_payments (order_id, invoice_number, amount, payment_mode, date) 
                                   VALUES ('$order_id', '$invoice_number', '$total_price', '$payment_mode', NOW())";
                mysqli_query($con, $insert_payment);

                // Clear the cart after successful order creation
                $empty_cart_query = "DELETE FROM cart_details WHERE user_id='$user_id'";
                mysqli_query($con, $empty_cart_query);

                // Fetch user email
                $user_query = "SELECT user_email FROM user_table WHERE user_id='$user_id'";
                $user_result = mysqli_query($con, $user_query);
                if ($user_row = mysqli_fetch_assoc($user_result)) {
                    $user_email = $user_row['user_email'];

                    // Email Subject & Body
                    $subject = "Order Confirmation - Invoice #$invoice_number";
                    $body = "<h3>Dear Customer,</h3>
                             <p>Thank you for your purchase! Your order has been successfully placed.</p>
                             <p><strong>Invoice Number:</strong> $invoice_number</p>
                              <p><strong>Payment Mode:</strong> $payment_mode</p>
                             <p><strong>Total Amount:</strong> $total_price</p>
                             <p>Your order will be delivered within 3 business days!</p>
                             <p>Best regards, <br> Treasure</p>";

                    // Send email
                    if (sendMail($user_email, $subject, $body)) {
                        $_SESSION['transaction_msg'] = '<script>
                            Swal.fire({
                                icon: "success",
                                title: "Transaction successful. Order has been placed. A confirmation email has been sent.",
                                showConfirmButton: false,
                                timer: 1500
                            });
                        </script>';
                    } else {
                        $_SESSION['transaction_msg'] = '<script>
                            Swal.fire({
                                icon: "warning",
                                title: "Order placed, but email failed to send.",
                                showConfirmButton: false,
                                timer: 1500
                            });
                        </script>';
                    }
                }

                header("Location: profile.php?my_orders");
                exit();
            } else {
                $_SESSION['transaction_msg'] = '<script>
                    Swal.fire({
                        icon: "error",
                        title: "Order creation failed. Please try again.",
                        showConfirmButton: false,
                        timer: 1500
                    });
                </script>';
                header("Location: checkout.php");
                exit();
            }
        } else {
            // Handle failed transactions
            $_SESSION['transaction_msg'] = '<script>
                Swal.fire({
                    icon: "error",
                    title: "Transaction failed.",
                    showConfirmButton: false,
                    timer: 1500
                });
            </script>';
            header("Location: checkout.php");
            exit();
        }
    }
}
?>
