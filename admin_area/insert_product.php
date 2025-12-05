<?php
include('../includes/connect.php');

if (isset($_POST['insert_product'])) {

    $product_title = mysqli_real_escape_string($con, $_POST['product_title']);
    $description = mysqli_real_escape_string($con, $_POST['description']);
    $product_keywords = mysqli_real_escape_string($con, $_POST['product_keywords']);
    $product_category = isset($_POST['product_category']) ? mysqli_real_escape_string($con, $_POST['product_category']) : '';
    $product_brands = isset($_POST['product_brands']) ? mysqli_real_escape_string($con, $_POST['product_brands']) : '';
    $product_price = isset($_POST['product_price']) ? floatval($_POST['product_price']) : 0;
    $product_stock = isset($_POST['product_stock']) ? intval($_POST['product_stock']) : 0;
    $product_status = 'true';

    // Validate required fields
    if ($product_title == '' || $description == '' || $product_keywords == '' || 
        $product_category == '' || $product_brands == '' || 
        $product_price <= 0 || $product_stock <= 0 || 
        empty($_FILES['product_image1']['name'])) {
        
        echo "<script>alert('Please fill all the fields correctly. Price and stock must be greater than 0.')</script>";
        exit();
    }

    // Image Upload Handling
    $product_image1 = $_FILES['product_image1']['name'];
    $product_image2 = $_FILES['product_image2']['name'] ?? '';
    $product_image3 = $_FILES['product_image3']['name'] ?? '';

    $temp_image1 = $_FILES['product_image1']['tmp_name'];
    $temp_image2 = $_FILES['product_image2']['tmp_name'] ?? '';
    $temp_image3 = $_FILES['product_image3']['tmp_name'] ?? '';

    move_uploaded_file($temp_image1, "./product_images/$product_image1");
    if (!empty($product_image2)) {
        move_uploaded_file($temp_image2, "./product_images/$product_image2");
    }
    if (!empty($product_image3)) {
        move_uploaded_file($temp_image3, "./product_images/$product_image3");
    }

    // Insert into database
    $insert_products = "INSERT INTO products (product_title, product_description, product_keywords, category_id, brand_id, 
                        product_image1, product_image2, product_image3, product_price, product_stock, date, status) 
                        VALUES ('$product_title', '$description', '$product_keywords', '$product_category', 
                        '$product_brands', '$product_image1', '$product_image2', '$product_image3', 
                        '$product_price', '$product_stock', NOW(), '$product_status')";

    $result_query = mysqli_query($con, $insert_products);

    if ($result_query) {
        echo "<script>window.open('./index.php?view_products','_self')</script>";
    } else {
        echo "<script>alert('Failed to insert product.')</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Insert Products - Admin Dashboard</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://getbootstrap.com/docs/5.3/assets/css/docs.css" rel="stylesheet">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="../style.css">
</head>
<body class="bg-light">
    <div class="container mt-3">
        <h1 class="text-center">Insert Products</h1>
        <form action="" method="post" enctype="multipart/form-data">
            <!-- Title -->
            <div class="form-outline mb-4 w-50 m-auto">
                <label for="product_title" class="form-label">Product Title</label>
                <input type="text" name="product_title" id="product_title" class="form-control" placeholder="Enter product title" autocomplete="off" required="required">
            </div>

            <!-- Description -->
            <div class="form-outline mb-4 w-50 m-auto">
                <label for="description" class="form-label">Product Description</label>
                <input type="text" name="description" id="description" class="form-control" placeholder="Enter product description" autocomplete="off" required="required">
            </div>

            <!-- Keywords --> 
            <div class="form-outline mb-4 w-50 m-auto">
                <label for="product_keywords" class="form-label">Product Keywords</label>
                <input type="text" name="product_keywords" id="product_keywords" class="form-control" placeholder="Enter product keywords" autocomplete="off" required="required">
            </div>
            
            <!-- Categories -->
            <div class="form-outline mb-4 w-50 m-auto">
                <select name="product_category" class="form-select" required>
                    <option value="">Select a Category</option>
                    <?php
                    $select_query = "SELECT * FROM categories";
                    $result_query = mysqli_query($con, $select_query);
                    while ($row = mysqli_fetch_assoc($result_query)) {
                        echo "<option value='{$row['category_id']}'>{$row['category_title']}</option>";
                    }
                    ?>
                </select>
            </div>

            <!-- Brands -->
            <div class="form-outline mb-4 w-50 m-auto">
                <select name="product_brands" class="form-select" required>
                    <option value="">Select a Brand</option>
                    <?php
                    $select_query = "SELECT * FROM brands";
                    $result_query = mysqli_query($con, $select_query);
                    while ($row = mysqli_fetch_assoc($result_query)) {
                        echo "<option value='{$row['brand_id']}'>{$row['brand_title']}</option>";
                    }
                    ?>
                </select>
            </div>

            <!-- Images -->
            <div class="form-outline mb-4 w-50 m-auto">
                <label for="product_image1" class="form-label">Product Image 1</label>
                <input type="file" name="product_image1" id="product_image1" class="form-control" required>
            </div>
            <div class="form-outline mb-4 w-50 m-auto">
                <label for="product_image2" class="form-label">Product Image 2</label>
                <input type="file" name="product_image2" id="product_image2" class="form-control">
            </div>
            <div class="form-outline mb-4 w-50 m-auto">
                <label for="product_image3" class="form-label">Product Image 3</label>
                <input type="file" name="product_image3" id="product_image3" class="form-control">
            </div>

            <!-- Price --> 
            <div class="form-outline mb-4 w-50 m-auto">
                <label for="product_price" class="form-label">Product Price</label>
                <input type="number" name="product_price" id="product_price" class="form-control" placeholder="Enter product price" min="1" required>
            </div>

            <!-- Stock --> 
            <div class="form-outline mb-4 w-50 m-auto">
                <label for="product_stock" class="form-label">Product Stock</label>
                <input type="number" name="product_stock" id="product_stock" class="form-control" placeholder="Enter product stock" min="1" required>
            </div>

            <div class="form-outline mb-4 w-50 m-auto">
                <input type="submit" name="insert_product" class="btn btn-info mb-3 px-3" value="Insert Product">
            </div>
        </form>
    </div>

    <script>
        document.querySelector('form').addEventListener('submit', function(event) {
            if (parseFloat(document.querySelector('#product_price').value) <= 0) {
                event.preventDefault();
                alert('Price must be greater than 0.');
            }
        });
    </script>
</body>
</html>
