<?php
include('../includes/connect.php');
include('../functions/common_function.php');
session_start();


if (!isset($_SESSION['admin_username'])) {
    header("Location: ./admin_login.php");  
    exit();
}
// Fetch total users
$total_users_query = "SELECT COUNT(user_id) AS total_users FROM user_table";
$total_users_result = mysqli_query($con, $total_users_query);
$total_users = mysqli_fetch_assoc($total_users_result)['total_users'];

// Fetch total products
$total_products_query = "SELECT COUNT(product_id) AS total_products FROM products";
$total_products_result = mysqli_query($con, $total_products_query);
$total_products = mysqli_fetch_assoc($total_products_result)['total_products'];

// Fetch total pending orders
$total_pending_orders_query = "SELECT COUNT(order_id) AS total_pending FROM order_pending WHERE order_status = 'pending'";
$total_pending_orders_result = mysqli_query($con, $total_pending_orders_query);
$total_pending_orders = mysqli_fetch_assoc($total_pending_orders_result)['total_pending'];

// Fetch total sales
$total_sales_query = "SELECT SUM(total_sold) AS total_sales FROM products";
$total_sales_result = mysqli_query($con, $total_sales_query);
$total_sales = mysqli_fetch_assoc($total_sales_result)['total_sales'];

$total_sales_query = "SELECT SUM(total_sold) AS total_sales FROM products";
$total_sales_result = mysqli_query($con, $total_sales_query);
$total_sales = mysqli_fetch_assoc($total_sales_result)['total_sales'];

// Fetch category-wise sales
$category_sales_query = "SELECT c.category_title, SUM(p.total_sold) AS category_sales
                          FROM products p
                          JOIN categories c ON p.category_id = c.category_id
                          GROUP BY c.category_title";
$category_sales_result = mysqli_query($con, $category_sales_query);

// Fetch brand-wise sales
$brand_sales_query = "SELECT b.brand_title, SUM(p.total_sold) AS brand_sales
                      FROM products p
                      JOIN brands b ON p.brand_id = b.brand_id
                      GROUP BY b.brand_title";
$brand_sales_result = mysqli_query($con, $brand_sales_query);

// Fetch product stock data for chart
$stock_data_query = "SELECT product_title, product_stock FROM products";
$stock_data_result = mysqli_query($con, $stock_data_query);

$categories = [];
$category_sales = [];
while ($row = mysqli_fetch_assoc($category_sales_result)) {
    $categories[] = $row['category_title'];
    $category_sales[] = $row['category_sales'];
}

$brands = [];
$brand_sales = [];
while ($row = mysqli_fetch_assoc($brand_sales_result)) {
    $brands[] = $row['brand_title'];
    $brand_sales[] = $row['brand_sales'];
}

$products = [];
$product_stocks = [];
while ($row = mysqli_fetch_assoc($stock_data_result)) {
    $products[] = $row['product_title'];
    $product_stocks[] = $row['product_stock'];
}

$product_sales_query = "SELECT product_title, total_sold FROM products";
$product_sales_result = mysqli_query($con, $product_sales_query);

$product_titles = [];
$product_sales = [];
while ($row = mysqli_fetch_assoc($product_sales_result)) {
    $product_titles[] = $row['product_title'];
    $product_sales[] = $row['total_sold'];
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <!--bootstrap css link--> 
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://getbootstrap.com/docs/5.3/assets/css/docs.css" rel="stylesheet">
    <!--fontawesome--> 
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
  
    <!--css file-->
    <link rel="stylesheet" href="../style.css">
    
      <!-- Chart.js Library -->
      <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
.footer{
    position:absolute;
    bottom:0;
}
body{
    overflow-x:hidden;
}
.product_img{
    width:100px;
    object-fit:contain;
}
.dashboard-box .box {
    width: 250px;
    padding: 20px;
    text-align: center;
    border-radius: 10px;
    background: linear-gradient(135deg, #6e8efb, #a777e3);
    color: white;
    box-shadow: 3px 3px 10px rgba(0, 0, 0, 0.2);
    transition: all 0.3s ease-in-out;
    cursor: pointer;
}

.dashboard-box .box:hover {
    filter: brightness(1.1);
}

    .box.clicked {
        background: linear-gradient(135deg, #ff7eb3, #ff758c); 
    }
    </style>
</head>
<body>
    <!--navbar-->
    <div class="container-fluid p-0">
        <!--first child--> 
        <nav class="navbar navbar-expand-lg navbar-light bg-info">
            <div class="container-fluid">
            <h3 class="fw-bold text-uppercase" style="font-size: 28px; color: white; text-shadow: 2px 2px 5px rgba(0, 0, 0, 0.5);">
                TREASURE
            </h3>
            <nav class="navbar navbar-expand-lg justify-content-center w-100">
    <ul class="navbar-nav text-center">
    <li class="nav-item d-inline-block mx-2">

     <li class="nav-item d-inline-block">
        <a href="index.php" class="nav-link my-1" style="font-size: 18px;" onmouseover="this.style.color='white'" onmouseout="this.style.color='black'"> Home </a>     
</li>
    <li class="nav-item d-inline-block mx-2">
        <a href="index.php?insert_product" class="nav-link my-1" style="font-size: 18px;" onmouseover="this.style.color='white'" onmouseout="this.style.color='black'"> Insert Products </a>     
</li>
<li class="nav-item d-inline-block mx-2">
        <a href="index.php?view_products" class="nav-link my-1" style="font-size: 18px;" onmouseover="this.style.color='white'" onmouseout="this.style.color='black'">View Products</a>
    </li>
        <li class="nav-item d-inline-block mx-2">
            <a href="index.php?product_sales" class="nav-link my-1" style="font-size: 18px;" onmouseover="this.style.color='white'" onmouseout="this.style.color='black'">Product Sales</a>
        </li>
        <li class="nav-item d-inline-block mx-2">
            <a href="index.php?insert_category" class="nav-link my-1" style="font-size: 18px;" onmouseover="this.style.color='white'" onmouseout="this.style.color='black'">Insert Categories</a>
        </li>
        <li class="nav-item d-inline-block mx-2">
            <a href="index.php?view_categories" class="nav-link my-1" style="font-size: 18px;" onmouseover="this.style.color='white'" onmouseout="this.style.color='black'">View Categories</a>
        </li>
        <li class="nav-item d-inline-block mx-2">
            <a href="index.php?insert_brand" class="nav-link my-1" style="font-size: 18px;" onmouseover="this.style.color='white'" onmouseout="this.style.color='black'">Insert Brands</a>
        </li>
        <li class="nav-item d-inline-block mx-2">
            <a href="index.php?view_brands" class="nav-link my-1" style="font-size: 18px;" onmouseover="this.style.color='white'" onmouseout="this.style.color='black'">View Brands</a>
        </li>
        <li class="nav-item d-inline-block mx-2">
            <a href="index.php?list_orders" class="nav-link my-1" style="font-size: 18px;" onmouseover="this.style.color='white'" onmouseout="this.style.color='black'">All Orders</a>
        </li>
        <li class="nav-item d-inline-block mx-2">
            <a href="index.php?list_payments" class="nav-link my-1" style="font-size: 18px;" onmouseover="this.style.color='white'" onmouseout="this.style.color='black'">All Payments</a>
        </li>
        <li class="nav-item d-inline-block mx-2">
            <a href="index.php?list_users" class="nav-link my-1" style="font-size: 18px;" onmouseover="this.style.color='white'" onmouseout="this.style.color='black'">List Users</a>
        </li>
    </ul>
</nav>
            </div>
        </nav>

<!-- Third Child -->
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
</div>

<div class="container my-5">
    <?php 
    if (!isset($_GET) || count($_GET) == 0) { 
    ?>
        <div class="row text-center">
            <div class="col-md-3">
                <div class="card shadow-lg" onclick="window.location.href='index.php?list_users'" style="cursor: pointer; background: #f8f9fa;">
                    <div class="card-body">
                        <h4 class="card-title text-primary">Total Users</h4>
                        <p class="card-text" style="font-size: 22px;"><?php echo $total_users; ?></p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card shadow-lg" onclick="window.location.href='index.php?view_products'" style="cursor: pointer; background: #f8f9fa;">
                    <div class="card-body">
                        <h4 class="card-title text-success">Total Products</h4>
                        <p class="card-text" style="font-size: 22px;"><?php echo $total_products; ?></p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card shadow-lg" onclick="window.location.href='index.php?list_orders'" style="cursor: pointer; background: #f8f9fa;">
                    <div class="card-body">
                        <h4 class="card-title text-warning">Pending Orders</h4>
                        <p class="card-text" style="font-size: 22px;"><?php echo $total_pending_orders; ?></p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card shadow-lg" onclick="window.location.href='index.php?product_sales'" style="cursor: pointer; background: #f8f9fa;">
                    <div class="card-body">
                        <h4 class="card-title text-danger">Total Sales</h4>
                        <p class="card-text" style="font-size: 22px;"><?php echo $total_sales; ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="container my-5">
        <div class="row">
            <div class="col-md-6">
                <div class="card shadow-lg">
                    <div class="card-body">
                        <h4 class="card-title text-primary">Sales by Category</h4>
                        <canvas id="categorySalesChart"></canvas>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card shadow-lg">
                    <div class="card-body">
                        <h4 class="card-title text-success">Sales by Brand</h4>
                        <canvas id="brandSalesChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-md-12">
                <div class="card shadow-lg">
                    <div class="card-body">
                        <h4 class="card-title text-warning">Product Stock</h4>
                        <canvas id="stockChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Chart for Sales by Category
        const categorySalesCtx = document.getElementById('categorySalesChart').getContext('2d');
        const categorySalesChart = new Chart(categorySalesCtx, {
            type: 'line',
            data: {
                labels: <?php echo json_encode($categories); ?>,
                datasets: [{
                    label: 'Sales by Category',
                    data: <?php echo json_encode($category_sales); ?>,
                    fill: false,
                    borderColor: 'rgba(75, 192, 192, 1)',
                    tension: 0.1
                }]
            }
        });

        // Chart for Sales by Brand
        const brandSalesCtx = document.getElementById('brandSalesChart').getContext('2d');
        const brandSalesChart = new Chart(brandSalesCtx, {
            type: 'line',
            data: {
                labels: <?php echo json_encode($brands); ?>,
                datasets: [{
                    label: 'Sales by Brand',
                    data: <?php echo json_encode($brand_sales); ?>,
                    fill: false,
                    borderColor: 'rgba(153, 102, 255, 1)',
                    tension: 0.1
                }]
            }
        });

        // Chart for Product Stock
        const stockCtx = document.getElementById('stockChart').getContext('2d');
        const stockChart = new Chart(stockCtx, {
            type: 'line',
            data: {
                labels: <?php echo json_encode($products); ?>,
                datasets: [{
                    label: 'Product Stock',
                    data: <?php echo json_encode($product_stocks); ?>,
                    fill: false,
                    borderColor: 'rgba(255, 99, 132, 1)',
                    tension: 0.1
                }]
            }
        });
    </script>



    <?php 
    }
    ?>
</div>

<script>
    function toggleColor(box) {
        box.classList.toggle("clicked"); 
    }
</script>

           <!--fourth child--> 
           <div class="container my-3">
             <?php
             if(isset($_GET['insert_category'])){
                include('insert_categories.php');
             }
             if(isset($_GET['insert_brand'])){
                include('insert_brands.php');
             }
             if(isset($_GET['insert_product'])){
                include('insert_product.php');
             }
             if(isset($_GET['insert_offer'])){
                include('insert_offer.php');
             }
             if(isset($_GET['view_products'])){
                include('view_products.php');
             }
             if(isset($_GET['edit_products'])){
                include('edit_products.php');
             }
             if(isset($_GET['delete_product'])){
                include('delete_product.php');
             }
             if(isset($_GET['view_categories'])){
                include('view_categories.php');
             }
             if(isset($_GET['view_brands'])){
                include('view_brands.php');
             }
             if(isset($_GET['edit_category'])){
                include('edit_category.php');
             }
             if(isset($_GET['edit_brands'])){
                include('edit_brands.php');
             }
             if(isset($_GET['delete_category'])){
                include('delete_category.php');
             }
             if(isset($_GET['delete_brands'])){
                include('delete_brands.php');
             }
             if(isset($_GET['list_orders'])){
                include('list_orders.php');
             }
             if(isset($_GET['list_payments'])){
                include('list_payments.php');
             }
             if(isset($_GET['list_users'])){
                include('list_users.php');
             }
             if(isset($_GET['delete_user'])){
                include('delete_user.php');
             }
             if(isset($_GET['delete_payment'])){
                include('delete_payment.php');
             }
             if(isset($_GET['delete_orders'])){
                include('delete_orders.php');
             }
             if(isset($_GET['product_sales'])){
               include('product_sales.php');
            }
            if(isset($_GET['view_offer'])){
                include('view_offer.php');
             }
             if(isset($_GET['edit_offer'])){
                include('edit_offer.php');
             }
             if(isset($_GET['delete_offer'])){
                include('delete_offer.php');
             }
             if(isset($_GET['view_category_products'])){
                include('view_category_products.php');
             }
             if(isset($_GET['view_brand_products'])){
                include('view_brand_products.php');
             }
              if(isset($_GET['out_of_stock'])){
                include('out_of_stock.php');
             }
             if(isset($_GET['search_product'])){
                include('search_product.php');
             }
            
               ?>
           </div>

           

    <!-- last child -->
    <?php
    include ("../includes/footer.php")
    ?>
    </div>

<!--bootstrap js link--> 
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
</body>
</html>
