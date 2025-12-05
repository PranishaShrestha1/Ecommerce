<?php
include('../includes/connect.php');
session_start(); 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Search Products</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://getbootstrap.com/docs/5.3/assets/css/docs.css" rel="stylesheet">

    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- Custom CSS -->
    <link rel="stylesheet" href="../style.css">
    <style>
        .footer {
            position: absolute;
            bottom: 0;
        }
    </style>
</head>
<body>

<!-- Navbar -->
<div class="container-fluid p-0">
    <nav class="navbar navbar-expand-lg navbar-light bg-info">
        <div class="container-fluid">
            <h3 class="fw-bold text-uppercase" style="font-size: 28px; color: white; text-shadow: 2px 2px 5px rgba(0, 0, 0, 0.5);">
                TREASURE
            </h3>
            <nav class="navbar navbar-expand-lg justify-content-center w-100">
                <ul class="navbar-nav text-center">
                    <li class="nav-item d-inline-block"><a href="index.php" class="nav-link my-1" style="font-size: 18px;" onmouseover="this.style.color='white'" onmouseout="this.style.color='black'">Home</a></li>
                    <li class="nav-item d-inline-block mx-2"><a href="index.php?insert_product" class="nav-link my-1" style="font-size: 18px;" onmouseover="this.style.color='white'" onmouseout="this.style.color='black'">Insert Products</a></li>
                    <li class="nav-item d-inline-block mx-2"><a href="index.php?view_products" class="nav-link my-1" style="font-size: 18px;" onmouseover="this.style.color='white'" onmouseout="this.style.color='black'">View Products</a></li>
                    <li class="nav-item d-inline-block mx-2"><a href="index.php?product_sales" class="nav-link my-1" style="font-size: 18px;" onmouseover="this.style.color='white'" onmouseout="this.style.color='black'">Product Sales</a></li>
                    <li class="nav-item d-inline-block mx-2"><a href="index.php?insert_category" class="nav-link my-1" style="font-size: 18px;" onmouseover="this.style.color='white'" onmouseout="this.style.color='black'">Insert Categories</a></li>
                    <li class="nav-item d-inline-block mx-2"><a href="index.php?view_categories" class="nav-link my-1" style="font-size: 18px;" onmouseover="this.style.color='white'" onmouseout="this.style.color='black'">View Categories</a></li>
                    <li class="nav-item d-inline-block mx-2"><a href="index.php?insert_brand" class="nav-link my-1" style="font-size: 18px;" onmouseover="this.style.color='white'" onmouseout="this.style.color='black'">Insert Brands</a></li>
                    <li class="nav-item d-inline-block mx-2"><a href="index.php?view_brands" class="nav-link my-1" style="font-size: 18px;" onmouseover="this.style.color='white'" onmouseout="this.style.color='black'">View Brands</a></li>
                    <li class="nav-item d-inline-block mx-2"><a href="index.php?list_orders" class="nav-link my-1" style="font-size: 18px;" onmouseover="this.style.color='white'" onmouseout="this.style.color='black'">All Orders</a></li>
                    <li class="nav-item d-inline-block mx-2"><a href="index.php?list_payments" class="nav-link my-1" style="font-size: 18px;" onmouseover="this.style.color='white'" onmouseout="this.style.color='black'">All Payments</a></li>
                    <li class="nav-item d-inline-block mx-2"><a href="index.php?list_users" class="nav-link my-1" style="font-size: 18px;" onmouseover="this.style.color='white'" onmouseout="this.style.color='black'">List Users</a></li>
                </ul>
            </nav>
        </div>
    </nav>

    <!-- User Info Bar -->
    <div class="row">
        <div class="col-md-12 bg-secondary p-2 text-white text-center">
            <?php
            if (!isset($_SESSION['admin_username'])) {
                echo "<span>Welcome Guest</span> | <a href='./admin_login.php' style='color: #ffcd3c;'>Login</a>";
            } else {
                echo "<span>Welcome " . $_SESSION['admin_username'] . "</span> | <a href='./admin_logout.php' style='color: #ffcd3c;'>Logout</a>";
            }
            ?>
            <a href="./admin_registration.php" class="ms-3" style="color: #ffcd3c;">Register</a>
        </div>
    </div>

    <!-- Search Results -->
    <div class="container my-4">
        <?php
        if (isset($_GET['search_data_product'])) {
            $search_data_value = $_GET['search_data'];

            $search_query = "SELECT * FROM `products` WHERE product_title LIKE '%$search_data_value%'";
            $result = mysqli_query($con, $search_query);
            $num_of_rows = mysqli_num_rows($result);

            if ($num_of_rows > 0) {
                echo "<h3 class='text-center text-danger'>Search Results</h3>";
        ?>
        <table class="table table-bordered mt-4">
            <thead class="bg-info">
                <tr>
                    <th>Product ID</th>
                    <th>Product Title</th>
                    <th>Product Image</th>
                    <th>Product Price</th>
                    <th>Stock</th>
                    <th>Edit</th>
                    <th>Delete</th>
                </tr>
            </thead>
            <tbody class="bg-secondary text-light">
                <?php
                while ($row = mysqli_fetch_assoc($result)) {
                    $product_id = $row['product_id'];
                    $product_title = $row['product_title'];
                    $product_image1 = $row['product_image1'];
                    $product_price = $row['product_price'];
                    $product_stock = $row['product_stock'];
                ?>
                <tr class="text-center">
                    <td><?php echo $product_id; ?></td>
                    <td><?php echo $product_title; ?></td>
                    <td><img src="./product_images/<?php echo $product_image1; ?>" style="width: 80px; height: 80px; object-fit: cover;" /></td>
                    <td><?php echo $product_price; ?>/-</td>
                    <td><?php echo $product_stock; ?></td>
                    <td><a href="index.php?edit_products=<?php echo $product_id; ?>" class="fa-solid fa-pen-to-square"></a></td>
                    <td>
                        <a href="#" data-toggle="modal" data-target="#modal<?php echo $product_id; ?>">
                            <i class="fa-solid fa-trash"></i>
                        </a>
                        <div class="modal fade" id="modal<?php echo $product_id; ?>" tabindex="-1" role="dialog" aria-labelledby="modalLabel<?php echo $product_id; ?>" aria-hidden="true">
                            <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                    <div class="modal-body">
                                        <h4>Are you sure you want to delete this?</h4>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">
                                            <a href="./index.php?search_product" class="text-light text-decoration-none">No</a>
                                        </button>
                                        <button type="button" class="btn btn-primary">
                                            <a href="index.php?delete_product=<?php echo $product_id; ?>" class="text-light text-decoration-none">Yes</a>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
        <?php
            } else {
                echo "<h5 class='text-center text-warning mt-3' style='font-size: 1.4rem; font-weight: bold;'>No matching products found for <em>$search_data_value</em>.</h5>";
            }
        }
        ?>
        <div class="text-center mt-3">
            <a href="index.php?view_products" class="btn btn-primary mt-3">← Back to All Products</a>
        </div>
    </div>
</div>

<?php include ("../includes/footer.php"); ?>

<!-- Bootstrap JS + jQuery -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" crossorigin="anonymous"></script>

</body>
</html>
