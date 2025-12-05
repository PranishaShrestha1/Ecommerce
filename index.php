<?php
include('includes/connect.php');
include('functions/common_function.php');
session_start();
// Check if the page is being filtered by category or brand
$category_filter = isset($_GET['category']) ? $_GET['category'] : null;
$brand_filter = isset($_GET['brand']) ? $_GET['brand'] : null;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ecommerce Website</title>
    <!-- Bootstrap CSS Link -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://getbootstrap.com/docs/5.3/assets/css/docs.css" rel="stylesheet">
    <!-- Font Awesome Link -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!-- CSS File -->
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            overflow-x: hidden;
        }
    </style>
</head>
<body>
<div class="container-fluid p-0">
    <!-- First child -->
    <nav class="navbar navbar-expand-lg navbar-light bg-info">
        <div class="container-fluid">
            <h3 class="fw-bold text-uppercase" style="font-size: 28px; color: white; text-shadow: 2px 2px 5px rgba(0, 0, 0, 0.5);">
                TREASURE
            </h3>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0 justify-content-center w-100 gap-4">
                    <li class="nav-item">
                        <a class="nav-link" style="font-size: 20px;" aria-current="page" href="index.php" onmouseover="this.style.color='white'" onmouseout="this.style.color='black'">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" style="font-size: 20px;" href="display_all.php" onmouseover="this.style.color='white'" onmouseout="this.style.color='black'">Products</a>
                    </li>
                    <?php
                    if (isset($_SESSION['username'])){
                        echo "<li class='nav-item'>
                            <a class='nav-link' href='./users_area/profile.php' style='font-size: 20px;' onmouseover='this.style.color=\"white\"' onmouseout='this.style.color=\"black\"'>My Account</a>
                        </li>";
                    } else{
                        echo "<li class='nav-item'>
                            <a class='nav-link' href='./users_area/user_registration.php' style='font-size: 20px;' onmouseover='this.style.color=\"white\"' onmouseout='this.style.color=\"black\"'>Register</a>
                        </li>";
                    }
                    ?>          
                    <li class="nav-item">
                        <a class="nav-link" style="font-size: 20px;" href="cart.php" onmouseover="this.style.color='white'" onmouseout="this.style.color='black'">
                            <i class="fa-solid fa-cart-shopping"></i><sup><?php cart_item(); ?></sup>
                        </a>
                    </li>
                </ul>
                <form class="d-flex" action="search_product.php" method="get">
                    <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search" name="search_data">
                    <input type="submit" value="Search" class="btn btn-outline-light" name="search_data_product">
                </form>
            </div>
        </div>
    </nav>

    <!-- Calling Cart Function -->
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


  
    <div class="mt-4"></div>

    <!-- Fourth child -->
    <div class="row px-1">
        <div class="col-md-10">
            <div class="row">
                <!-- Fetching Products -->
                <?php
                // Calling function
                getproducts();
                get_unique_categories();
                get_unique_brands();

                if (!isset($_GET) || count($_GET) == 0) {
                $user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;

                get_recommendations($user_id);
                
                }
                ?>
            </div> 
        </div> 

        <div class="col-md-2 bg-secondary p-0">
            <!-- Brands to be displayed -->
            <ul class="navbar-nav me-auto text-center">
                <li class="nav-item bg-info">
                    <a href="#" class="nav-link text-light"><h4>Brands</h4></a>
                </li>
                <?php
                getbrands();
                ?>
            </ul>

            <!-- Categories to be displayed -->
            <ul class="navbar-nav me-auto text-center">
                <li class="nav-item bg-info">
                    <a href="#" class="nav-link text-light"><h4>Categories</h4></a>
                </li>
                <?php
                getcategories();
                ?>
            </ul>
        </div>
    </div>

    <!-- Last child -->
    <?php
    include("./includes/footer.php");
    ?>

</div> 

<!-- Bootstrap JS Link -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
