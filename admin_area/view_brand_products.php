<?php
include('../includes/connect.php');

if (isset($_GET['view_brand_products'])) {
    $brand_id = $_GET['view_brand_products'];
    
    // Fetch brand title for display
    $get_brand = "SELECT brand_title FROM brands WHERE brand_id = '$brand_id'";
    $run_brand = mysqli_query($con, $get_brand);
    $brand_data = mysqli_fetch_assoc($run_brand);
    $brand_title = $brand_data['brand_title'];
    
    // Fetch products related to the selected brand
    $get_products = "SELECT * FROM products WHERE brand_id = '$brand_id'";
    $run_products = mysqli_query($con, $get_products);
    
    if (mysqli_num_rows($run_products) > 0) {
        echo "<h3 class='text-center text-success'>Products in $brand_title</h3>";
        echo "<div class='row'>";
        while ($row = mysqli_fetch_assoc($run_products)) {
            $product_id = $row['product_id'];
            $product_title = $row['product_title'];
            $product_description = $row['product_description'];
            $product_image1 = $row['product_image1'];
            $product_price = $row['product_price'];
            ?>
            <div class="col-md-4 mb-3 d-flex align-items-stretch">
                <div class="card w-100">
                    <img src="./product_images/<?php echo $product_image1; ?>" class="card-img-top" alt="<?php echo $product_title; ?>">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title"><?php echo $product_title; ?></h5>
                        <p class="card-text flex-grow-1"><?php echo $product_description; ?></p>
                        <p class="card-text"><strong>Price: Rs. <?php echo $product_price; ?>/-</strong></p>
                    </div>
                </div>
            </div>
            <?php
        }
        echo "</div>";
    } else {
       echo "<p class='text-center text-danger' style='font-size: 1.6rem; font-weight: bold;'>No products found in this brand.</p>";
    }
}
?>
<a href="index.php?view_brands" class="btn btn-primary mt-3">←Back to View Brands</a>
