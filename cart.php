<?php
include('includes/connect.php');
include('functions/common_function.php');
session_start();

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    echo "<script>window.open('./users_area/user_login.php','_self');</script>";
    exit();
}

function add_to_cart($product_id) {
    global $con;
    $user_id = $_SESSION['user_id']; 
    // Check if the product already exists in the cart
    $check_query = "SELECT * FROM cart_details WHERE user_id='$user_id' AND product_id='$product_id'";
    $check_result = mysqli_query($con, $check_query);
    $check_count = mysqli_num_rows($check_result);

    if ($check_count == 0) {
        $insert_query = "INSERT INTO cart_details (user_id, product_id, quantity) VALUES ('$user_id', '$product_id', 1)";
        mysqli_query($con, $insert_query);
    } else {
        // If product already exists, just update the quantity
        $update_query = "UPDATE cart_details SET quantity = quantity + 1 WHERE user_id='$user_id' AND product_id='$product_id'";
        mysqli_query($con, $update_query);
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ecommerce Website - Cart Details</title>
    <!-- Bootstrap CSS link -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://getbootstrap.com/docs/5.3/assets/css/docs.css" rel="stylesheet">
    <!-- Font awesome link -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css"
        integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!-- CSS file -->
    <link rel="stylesheet" href="style.css">
    <style>
        .cart_img {
            width: 80px;
            height: 80px;
            object-fit: contain;
        }
    </style>
</head>

<body>
    <!-- Navbar -->
    <div class="container-fluid p-0">
        <!-- First child -->
        <nav class="navbar navbar-expand-lg navbar-light bg-info">
            <div class="container-fluid">
                <h3 class="fw-bold text-uppercase" style="font-size: 28px; color: white; text-shadow: 2px 2px 5px rgba(0, 0, 0, 0.5);">
                    TREASURE
                </h3>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
                    aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0 justify-content-center w-100 gap-4">
                        <li class="nav-item">
                            <a class="nav-link" style="font-size: 20px;"  aria-current="page" href="index.php" onmouseover="this.style.color='white'" onmouseout="this.style.color='black'">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" style="font-size: 20px;" href="display_all.php" onmouseover="this.style.color='white'" onmouseout="this.style.color='black'">Products</a>
                        </li>
                        <?php
                        if(isset($_SESSION['username'])){
                            echo"  <li class='nav-item'>
                                  <a class='nav-link' href='./users_area/profile.php' style='font-size: 20px;'onmouseover='this.style.color=\"white\"' onmouseout='this.style.color=\"black\"'>My Account</a>
                                </li>";
                        } else {
                            echo"  <li class='nav-item'>
                                  <a class='nav-link'  href='./users_area/user_registration.php' style='font-size: 20px;' onmouseover='this.style.color=\"white\"' onmouseout='this.style.color=\"black\"'>Register</a>
                                </li>";
                        }
                        ?>
                        <li class="nav-item">
                            <a class="nav-link" style="font-size: 20px;" href="cart.php"><i class="fa-solid fa-cart-shopping" onmouseover="this.style.color='white'" onmouseout="this.style.color='black'"></i><sup><?php cart_item(); ?></sup></a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
        <?php cart(); ?>
        <!-- Second child -->
        <div class="row">
    <div class="col-md-12 bg-secondary p-2 text-white text-center">
        <?php
        if (!isset($_SESSION['username'])) {
            echo "<span>Welcome Guest</span> | <a href='./users_area/user_login.php' style='color: #ffcd3c;'>Login</a>";
        } else {
            echo "<span>Welcome " . $_SESSION['username'] . "</span> | <a href='./users_area/logout.php' style='color: #ffcd3c;'>Logout</a>";
        }
        ?>
    </div>
</div>

        <!-- Fourth child table -->
        <div class="container" style="margin-top: 50px;">
            <div class="row">
                <form action="cart.php" method="post">
                    <table class="table table-bordered text-center">
                        <?php
                        $user_id = $_SESSION['user_id'];  
                        $total_price = 0;
                        $cart_query = "SELECT c.product_id, c.quantity, 
                                      COALESCE(p.product_title) AS product_title, 
                                      COALESCE(p.product_price) AS product_price, 
                                      COALESCE(p.product_image1) AS product_image
                                   FROM cart_details c
                                   LEFT JOIN products p ON c.product_id = p.product_id 
                                   WHERE c.user_id = '$user_id'";

                        $result_cart = mysqli_query($con, $cart_query);
                        $result_count = mysqli_num_rows($result_cart);
                        if ($result_count > 0) {
                            echo "    <thead>
                                        <tr>
                                        <th>Product Title</th>
                                        <th>Product Image</th>
                                        <th>Quantity</th>
                                        <th>Price</th>
                                        <th>Remove</th>
                                        <th colspan='2'>Operations</th>
                                        </tr>
                                    </thead>
                                    <tbody>";
                            while ($row = mysqli_fetch_array($result_cart)) {
                                $product_id = $row['product_id'];
                                $product_title = $row['product_title'];
                                $product_price = $row['product_price'];
                                $product_image1 = $row['product_image'];
                                $quantity = max(1, $row['quantity']); 

                                // Calculate total price for this product based on quantity
                                $total_item_price = $product_price * $quantity;
                                $total_price += $total_item_price; 

                                ?>
                                    <tr>
                                        <td><?php echo $product_title ?></td>
                                        <td><img src="./admin_area/product_images/<?php echo $product_image1; ?>" alt="" class="cart_img"></td>
                                        <td>
    <?php
    // Get the available stock for this product
    $stock_query = "SELECT product_stock FROM products WHERE product_id = '$product_id'";
    $stock_result = mysqli_query($con, $stock_query);
    $stock_row = mysqli_fetch_assoc($stock_result);
    $available_stock = $stock_row['product_stock'];

    // Ensure the quantity does not exceed available stock
    $max_quantity = min($quantity, $available_stock);
    ?>
    <input type="number" name="qty[<?php echo $product_id; ?>]" class="form-input w-50" 
           value="<?php echo $max_quantity; ?>" min="1" max="<?php echo $available_stock; ?>">
</td>

                                        <td>Rs. <?php echo $product_price ?>/-</td>
                                        <td><input type="checkbox" name="removeitem[]" value="<?php echo $product_id ?>"></td>
                                        <td>
                                            <input type="submit" value="Update Cart" class="bg-info px-3 py-2 border-0 mx-3" name="update_cart">
                                            <input type="submit" value="Remove Cart" class="bg-info px-3 py-2 border-0 mx-3" name="remove_cart">
                                        </td>
                                    </tr>
                        <?php
                            }
                        } else {
                            echo "<h2 class='text-center text-danger'>Cart is empty.</h2>";
                        }
                        ?>
                        </tbody>
                    </table>

                    <!-- Subtotal -->
                    <div class="d-flex mb-5">
                        <?php
                        if ($result_count > 0) {
                            echo "<h4 class='px-3'>Subtotal: <strong class='text-info'> Rs. $total_price/-</strong></h4>
                            <input type='submit' value='Continue Shopping' class='bg-info px-3 py-2 border-0 mx-3' name='continue_shopping'>
                            <button class='bg-secondary px-3 py-2 border-0'><a href='./users_area/checkout.php' class='text-light text-decoration-none'>Checkout</a></button>";
                        } else {
                            echo "<input type='submit' value='Continue Shopping' class='bg-info px-3 py-2 border-0 mx-3' name='continue_shopping'>";
                        }
                        if (isset($_POST['continue_shopping'])) {
                            echo "<script>window.open('index.php','_self')</script>";
                        }
                        ?>
                    </div>
                </form>
            </div>
        </div>

        <!-- Function to remove items -->
        <?php
        function remove_cart_item() {
            global $con;
            if (isset($_POST['remove_cart'])) {
                foreach ($_POST['removeitem'] as $remove_id) {
                    $delete_query = "DELETE FROM cart_details WHERE product_id='$remove_id'";
                    mysqli_query($con, $delete_query);
                }
                echo "<script>window.open('cart.php','_self')</script>";
            }
        }
        remove_cart_item();

        // Function to update cart quantities
        if (isset($_POST['update_cart'])) {
            foreach ($_POST['qty'] as $product_id => $qty) {
                $update_quantity = "UPDATE cart_details SET quantity='$qty' WHERE user_id='{$_SESSION['user_id']}' AND product_id='$product_id'";
                mysqli_query($con, $update_quantity);
            }
            echo "<script>window.open('cart.php','_self')</script>";
        }
        ?>

        <!-- Last child -->
        <?php include("./includes/footer.php"); ?>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
