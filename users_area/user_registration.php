<?php
include('../includes/connect.php');
include('../functions/common_function.php');
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Registration</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<!-- Navbar -->
<div class="container-fluid p-0">
<nav class="navbar navbar-expand-lg navbar-light bg-info">
  <div class="container-fluid">
    <h3 class="fw-bold text-uppercase" style="font-size: 28px; color: white; text-shadow: 2px 2px 5px rgba(0, 0, 0, 0.5);">
        TREASURE
    </h3>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0 justify-content-center w-100 gap-4">
        <li class="nav-item">
          <a class="nav-link" style="font-size: 20px;" href="../index.php">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" style="font-size: 20px;" href="../display_all.php">Products</a>
        </li>
      </ul>
    </div>
  </div>
</nav>
</div>

<!-- Registration Form -->
<div class="container-fluid my-3">
    <h2 class="text-center">New User Registration</h2>
    <div class="row d-flex align-items-center justify-content-center">
        <div class="col-lg-12 col-xl-6">
                <form action="" method="post" enctype="multipart/form-data" autocomplete="off">

                <!-- Username -->
                <div class="form-outline mb-4">
                    <label for="user_username" class="form-label">Username</label>
                    <input type="text" id="user_username" class="form-control" placeholder="Enter your username" oninput="this.value=this.value.replace(/[^A-Z a-z]/g, '')" required name="user_username"/>
                </div>

                <!-- Email -->
                <div class="form-outline mb-4">
                    <label for="user_email" class="form-label">Email</label>
                  <input type="email" id="user_email" class="form-control"
       placeholder="Enter your email"
       required name="user_email"
       pattern="^(?=[^@]*[a-zA-Z])[^@]+@[^@]+\.[a-zA-Z]{2,}$"
       title="Email must contain at least one letter before the @ symbol." />

                </div>
                <!-- Image -->
                <div class="form-outline mb-4">
                    <label for="user_image" class="form-label">User Image</label>
                    <input type="file" id="user_image" class="form-control" required name="user_image"/>
                </div>

                <!-- Password -->
                <div class="form-outline mb-4">
                    <label for="user_password" class="form-label">Password</label>
                    <input type="password" id="user_password" class="form-control" placeholder="Enter your password" required name="user_password"/>
                </div>

                <!-- Confirm Password -->
                <div class="form-outline mb-4">
                    <label for="conf_user_password" class="form-label">Confirm Password</label>
                    <input type="password" id="conf_user_password" class="form-control" placeholder="Confirm password" required name="conf_user_password"/>
                </div>

                <!-- Address -->
                <div class="form-outline mb-4">
                    <label for="user_address" class="form-label">Address</label>
                    <input type="text" id="user_address" class="form-control" placeholder="Enter your address" oninput="this.value=this.value.replace(/[^A-Z a-z]/g, '')" required name="user_address"/>
                </div>

                <!-- Contact -->
                <div class="form-outline mb-4">
                    <label for="user_contact" class="form-label">Contact</label>
                    <input type="text" id="user_contact" class="form-control"
                        placeholder="Enter your mobile number"
                        required name="user_contact"
                        pattern="^(97|98)\d{8}$"
                        title="Phone number must start with 97 or 98 and be exactly 10 digits." />
                </div>

                <div class="mt-4 pt-2">
                    <input type="submit" value="Register" class="bg-info py-2 px-3 border-0" name="user_register">
                    <p class="small fw-bold mt-2 pt-1 mb-0">Already have an account? <a href="user_login.php" class="text-danger">Login</a></p>
                </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>

<?php
if (isset($_POST['user_register'])) {
    $user_username = mysqli_real_escape_string($con, $_POST['user_username']);
    $user_email = mysqli_real_escape_string($con, $_POST['user_email']);
    $user_password = $_POST['user_password'];
    $hash_password = password_hash($user_password, PASSWORD_DEFAULT);
    $conf_user_password = $_POST['conf_user_password'];
    $user_address = mysqli_real_escape_string($con, $_POST['user_address']);
    $user_contact = $_POST['user_contact'];
    $user_image = $_FILES['user_image']['name'];
    $user_image_tmp = $_FILES['user_image']['tmp_name'];

    // Validate phone number format (server-side)
    if (!preg_match('/^(97|98)\d{8}$/', $user_contact)) {
        echo "<script>alert('Phone number must start with 97 or 98 and be exactly 10 digits.')</script>";
        exit();
    }

    // Check for existing user
    $select_query = "SELECT * FROM user_table WHERE username='$user_username' OR user_email='$user_email'";
    $result = mysqli_query($con, $select_query);
    $rows_count = mysqli_num_rows($result);

    if ($rows_count > 0) {
    } elseif ($user_password != $conf_user_password) {
    } else {
        move_uploaded_file($user_image_tmp, "./user_images/$user_image");

        $insert_query = "INSERT INTO user_table (username, user_email, user_password, user_image, user_address, user_mobile)
                         VALUES('$user_username', '$user_email', '$hash_password', '$user_image', '$user_address', '$user_contact')";
        $sql_execute = mysqli_query($con, $insert_query);

        if ($sql_execute) {
            $_SESSION['success_message'] = 'Registered successfully!';
            echo "<script>window.location.href = 'user_login.php';</script>";
            exit();
        } else {
            echo "<script>alert('Error during registration. Please try again.')</script>";
        }
    


        // Cart handling
        $select_cart_items = "SELECT * FROM cart_details WHERE user_id='$user_id'";
        $result_cart = mysqli_query($con, $select_cart_items);
        $rows_count_cart = mysqli_num_rows($result_cart);

        if ($rows_count_cart > 0) {
            $_SESSION['username'] = $user_username;
            echo "<script>alert('You have items in your cart')</script>";
            echo "<script>window.open('checkout.php','_self')</script>";
        } else {
            echo "<script>window.open('../index.php','_self')</script>";
        }
    }
}

include("../includes/footer.php");
?>