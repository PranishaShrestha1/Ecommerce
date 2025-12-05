<?php 
include('../includes/connect.php');
include('../functions/common_function.php');

if (!isset($_SESSION['user_id'])) {
    echo "<script>window.location.href = 'login.php';</script>";
    exit();
}

$user_id = $_SESSION['user_id'];
$cart_total = 0;
$random_product_id = rand(1000, 9999); 

// Fetch total cart amount
$get_cart = "SELECT c.quantity, COALESCE(p.product_price) AS product_price 
             FROM cart_details c 
             LEFT JOIN products p ON c.product_id = p.product_id 
             WHERE c.user_id='$user_id'"; 

$run_cart = mysqli_query($con, $get_cart);
while ($cart_item = mysqli_fetch_array($run_cart)) {
    $quantity = $cart_item['quantity'];
    $price = $cart_item['product_price'];
    $cart_total += ($quantity * $price);
}

// Convert total amount to paisa for Khalti
$cart_total_paisa = $cart_total * 100;

// Fetch user details
$get_user = "SELECT username, user_email, user_mobile FROM user_table WHERE user_id='$user_id'";
$run_user = mysqli_query($con, $get_user);
$user_data = mysqli_fetch_array($run_user);

$username = $user_data['username'];
$user_email = $user_data['user_email'];
$user_phone = $user_data['user_mobile'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Page</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<style>
    .payment_img {
        width: 90%;
        margin: auto;
        display: block;
        cursor: pointer; 
    }
</style>
<body>
    <div class="container">
        <h2 class="text-center text-info">Payment Options</h2>
        <div class="row d-flex justify-content-center align-items-center my-5">
            <div class="col-md-6">
                <!-- Payment Form -->
                <form id="paymentForm" action="payment_request.php" method="POST">
                    <input type="hidden" name="inputAmount4" value="<?php echo $cart_total; ?>">
                    <input type="hidden" name="inputPurchasedOrderId4" value="<?php echo $random_product_id; ?>">
                    <input type="hidden" name="inputPurchasedOrderName" value="E-commerce website">
                    <input type="hidden" name="inputName" value="<?php echo $username; ?>">
                    <input type="hidden" name="inputEmail" value="<?php echo $user_email; ?>">
                    <input type="hidden" name="inputPhone" value="<?php echo $user_phone; ?>">
                    <input type="hidden" name="user_id" value="<?php echo $user_id; ?>">
                    <img src="../images/khalti.jpg" alt="Pay with Khalti" class="payment_img" id="khalti-image">
                </form>
            </div>
            <div class="col-md-6">
                <a href="order.php?user_id=<?php echo $user_id; ?>&payment_mode=Cash on Delivery">
                    <h2 class="text-center">Cash on Delivery</h2>
                </a>
            </div>
        </div>
    </div>

    <script>
        document.getElementById("khalti-image").onclick = function() {
            document.getElementById("paymentForm").submit();
        };
    </script>
</body>
</html>