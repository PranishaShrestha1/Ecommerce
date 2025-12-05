<?php 
include('../includes/connect.php');
include('../functions/common_function.php');
include('../sendmail.php');

if (!isset($_GET['user_id']) || !isset($_GET['payment_mode'])) {
    echo "<script>window.open('login.php','_self');</script>";
    exit();
}

$user_id = $_GET['user_id'];
$payment_mode = $_GET['payment_mode']; 

$total_price = 0;
$invoice_number = mt_rand();
$status = 'Pending';

$cart_query_price = "SELECT * FROM cart_details WHERE user_id='$user_id'";  
$result_cart_price = mysqli_query($con, $cart_query_price);
$count_products = mysqli_num_rows($result_cart_price);

while ($row_price = mysqli_fetch_array($result_cart_price)) {
    $product_id = $row_price['product_id'];
    $quantity = $row_price['quantity']; 
    $product_price = 0;

    $select_product = "SELECT product_price, product_stock FROM products WHERE product_id='$product_id'";   
    $run_product = mysqli_query($con, $select_product);
    
    if (mysqli_num_rows($run_product) > 0) {
        $row_product = mysqli_fetch_array($run_product);
        $product_price = $row_product['product_price'];
        $current_stock = $row_product['product_stock'];

        $new_stock = $current_stock - $quantity;
        $update_stock = "UPDATE products SET product_stock='$new_stock' WHERE product_id='$product_id'";
        mysqli_query($con, $update_stock);
    }
    
    $total_price += ($product_price * $quantity);
}

// Insert into user_orders
$insert_orders = "INSERT INTO user_orders (user_id, amount_due, invoice_number, product_id, total_products, payment_mode, order_date, order_status) 
                  VALUES ('$user_id', '$total_price', '$invoice_number', '$product_id','$count_products', '$payment_mode', NOW(), '$status')";
$result_query = mysqli_query($con, $insert_orders);

if ($result_query) {
    // Get the last inserted order_id
    $order_id = mysqli_insert_id($con);

    // Insert into order_pending table
    $insert_pending_orders = "INSERT INTO order_pending (order_id, user_id, invoice_number, product_id, quantity, order_status, date) 
                              VALUES ('$order_id','$user_id', '$invoice_number', '$product_id', '$quantity', '$status', NOW())";
    mysqli_query($con, $insert_pending_orders);

    // Insert into user_payments table
    $insert_payment = "INSERT INTO user_payments (order_id, invoice_number, amount, payment_mode, date) 
                       VALUES ('$order_id', '$invoice_number', '$total_price', '$payment_mode', NOW())";
    mysqli_query($con, $insert_payment);
}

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
    }}

if ($result_query) {
    echo "<script>window.open('profile.php','_self')</script>";
}

// Clear cart
$empty_cart = "DELETE FROM cart_details WHERE user_id='$user_id'";  
mysqli_query($con, $empty_cart);
?>