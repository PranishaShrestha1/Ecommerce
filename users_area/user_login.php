<?php 
include('../includes/connect.php');
include('../functions/common_function.php');
@session_start();
if (isset($_SESSION['success_message'])) {
    echo '<div class="alert alert-success text-center">' . $_SESSION['success_message'] . '</div>';
    unset($_SESSION['success_message']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Login</title>
    <!-- Bootstrap CSS link -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://getbootstrap.com/docs/5.3/assets/css/docs.css" rel="stylesheet">
</head>
<style>
body{
    overflow-x:hidden;
}
</style>
<body>
    <div class="container-fluid my-3">
        <h2 class="text-center">User Login</h2>
        <div class="row d-flex align-items-center justify-content-center mt-5">
            <div class="col-lg-12 col-xl-6">
            <form action="" method="post" enctype="multipart/form-data">
                   <!-- Username field-->
                <div class="form-outline mb-4">
                    <label for="user_username" class="form-label">Username</label>
                    <input type="text" id="user_username" class="form-control" placeholder="Enter your username" oninput="this.value=this.value.replace(/[^A-Z a-z]/g, '')" autocomplete="off" required="required" name="user_username"/>
                </div>
                
                <!-- Password field-->
                <div class="form-outline mb-4">
                    <label for="user_password" class="form-label">Password</label>
                    <input type="password" id="user_password" class="form-control" placeholder="Enter your password" autocomplete="off" required="required" name="user_password"/>
                </div>
               
                <div class="mt-4 pt-2">
                    <input type="submit" value="Login" class="bg-info py-2 px-3 border-0" name="user_login">
                    <p class="small fw-bold mt-2 pt-1 mb-0">Don't have an account ? <a href="user_registration.php" class="text-danger"> Register</a></p>
                </div>
            </form>
            </div>
        </div>
    </div>  
</body>
</html>

<?php
if(isset($_POST['user_login'])){
    $user_username = mysqli_real_escape_string($con,$_POST['user_username']);
    $user_password = $_POST['user_password'];

    // Select query to fetch the user based on the username
    $select_query = "SELECT * FROM `user_table` WHERE username='$user_username'";
    $result = mysqli_query($con, $select_query);
    $row_count = mysqli_num_rows($result);
    $row_data = mysqli_fetch_assoc($result);

    if($row_count > 0){
        if(password_verify($user_password, $row_data['user_password'])){
            $_SESSION['user_id'] = $row_data['user_id'];  
            $_SESSION['username'] = $user_username;
            $user_id = $_SESSION['user_id'];
            
            // Check if there was a pending cart action before login
            if(isset($_SESSION['pending_cart'])) {
                $product_id = $_SESSION['pending_cart'];
                $quantity = $_SESSION['pending_quantity'];
                unset($_SESSION['pending_cart']);
                unset($_SESSION['pending_quantity']);
                
                // Redirect to add the product to the cart
                echo "<script>window.open('../index.php?add_to_cart=$product_id&quantity=$quantity','_self');</script>";
                exit();
            }
            
            // Check if the user already has items in the cart
            $select_query_cart = "SELECT * FROM `cart_details` WHERE user_id='$user_id'";
            $select_cart = mysqli_query($con, $select_query_cart);
            $row_count_cart = mysqli_num_rows($select_cart);

            if($row_count_cart > 0){
                // If the cart has items, redirect to the cart page
                echo "<script>window.open('../cart.php','_self')</script>";
            } else {
                // If no items are in the cart, redirect to the index page
                echo "<script>window.open('../index.php','_self')</script>";
            }
        } else {
            echo "<script>alert('Invalid Credentials')</script>";  
        }
    } else {
        echo "<script>alert('Invalid Credentials')</script>";
    }
}
?>