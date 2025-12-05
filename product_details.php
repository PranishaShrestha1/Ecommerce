<?php
include('includes/connect.php');
include('functions/common_function.php'); 
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ecommerce Website</title>
    <!-- Bootstrap CSS link -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://getbootstrap.com/docs/5.3/assets/css/docs.css" rel="stylesheet">
    <!-- Font awesome link -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!-- CSS file -->
    <link rel="stylesheet" href="style.css">
    <style>
        .recommended-slider {
            display: flex;
            overflow-x: auto;
            gap: 10px;
            padding: 10px;
        }

        .recommended-item {
            flex: 0 0 auto;
            width: 200px; 
            transition: transform 0.5s ease;
        }

        .recommended-item:hover {
            transform: scale(1.05);
        }

        .recommended-item .card {
            border: none;
        }

        .recommended-item img {
            width: 100%;
            height: auto;
            max-height: 200px; 
            object-fit: cover;
        }

        .recommended-item .card-body {
            padding: 10px;
        }
    </style>
</head>
<body>
    <div class="container-fluid p-0">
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
                        if (isset($_SESSION['username'])) {
                            echo "<li class='nav-item'>
                                    <a class='nav-link' href='./users_area/profile.php' style='font-size: 20px;' onmouseover='this.style.color=\"white\"' onmouseout='this.style.color=\"black\"'>My Account</a>
                                  </li>";
                        } else {
                            echo "<li class='nav-item'>
                                    <a class='nav-link' href='./users_area/user_registration.php' style='font-size: 20px;' onmouseover='this.style.color=\"white\"' onmouseout='this.style.color=\"black\"'>Register</a>
                                  </li>";
                        }
                        ?>
                        <li class="nav-item">
                            <a class="nav-link" style="font-size: 20px;" href="cart.php" onmouseover="this.style.color='white'" onmouseout="this.style.color='black'"><i class="fa-solid fa-cart-shopping"></i><sup><?php cart_item(); ?></sup></a>
                        </li>
                    </ul>
                    <form class="d-flex" action="search_product.php" method="get">
                        <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search" name="search_data">
                        <input type="submit" value="Search" class="btn btn-outline-light" name="search_data_product">
                    </form>
                </div>
            </div>
        </nav>
        <?php cart(); ?>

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

        <div class="row px-1">
            <div class="col-md-10">
                <div class="row">
                    <?php
                    $product_id = $_GET['product_id'];
                    view_details();
                    get_unique_categories();
                    get_unique_brands();
                    
                    // Calling recommended products function 
                    show_recommended_products($product_id); 
                    ?>
                </div>
            </div>
            <div class="col-md-2 bg-secondary p-0" style="margin-top: 20px;" >
                <ul class="navbar-nav me-auto text-center">
                    <li class="nav-item bg-info">
                        <a href="#" class="nav-link text-light"><h4>Brands</h4></a>
                    </li>
                    <?php getbrands(); ?>
                </ul>
                <ul class="navbar-nav me-auto text-center">
                    <li class="nav-item bg-info">
                        <a href="#" class="nav-link text-light"><h4>Categories</h4></a>
                    </li>
                    <?php getcategories(); ?>
                </ul>
            </div>
        </div>
    </div>


    <?php include ("./includes/footer.php"); ?>
</div>

<!-- Bootstrap JS link -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- JavaScript for slider dragging -->
<script>
    const slider = document.querySelector('.recommended-slider');
    let isMouseDown = false;
    let startX, scrollLeft;

    slider.addEventListener('mousedown', (e) => {
        isMouseDown = true;
        startX = e.pageX - slider.offsetLeft;
        scrollLeft = slider.scrollLeft;
    });

    slider.addEventListener('mouseleave', () => {
        isMouseDown = false;
    });

    slider.addEventListener('mouseup', () => {
        isMouseDown = false;
    });

    slider.addEventListener('mousemove', (e) => {
        if (!isMouseDown) return;
        e.preventDefault();
        const x = e.pageX - slider.offsetLeft;
        const walk = (x - startX) * 2;
        slider.scrollLeft = scrollLeft - walk;
    });
</script>

</body>
</html>
