<?php
include('../includes/connect.php');

// Set the number of products per page
$products_per_page = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$start_from = ($page - 1) * $products_per_page;

$total_products_query = "SELECT COUNT(*) AS total_products FROM products";
$result = mysqli_query($con, $total_products_query);
$row = mysqli_fetch_assoc($result);
$total_products = $row['total_products'];

$total_pages = ceil($total_products / $products_per_page);

// Fetch products for the current page
$get_products = "SELECT * FROM products LIMIT $start_from, $products_per_page";
$result = mysqli_query($con, $get_products);
$number = $start_from;

if (!$result) {
    die("Error fetching products: " . mysqli_error($con));
}
?>

<style>
.hamburger {
    display: flex;
    flex-direction: column;
    justify-content: center;
    margin-right: 10px;
    cursor: pointer;
}
.hamburger span {
    height: 4px;
    width: 25px;
    background: #000;
    margin: 3px 0;
    border-radius: 2px;
}
</style>

<div class="position-relative text-center mb-4">
    <h3 class="text-success">All Products</h3>

    <!-- Hamburger Icon -->
    <a href="index.php?out_of_stock" class="hamburger position-absolute" style="top: 0.5rem; right: 0.5rem;" title="View Out-of-Stock Products">
        <span></span>
        <span></span>
        <span></span>
    </a>

    <!-- Search Form -->
    <form class="position-absolute d-flex" action="search_product.php" method="get" style="top: 0.5rem; right: 5rem; width: 180px;">
        <input class="form-control form-control-sm me-1" type="search" placeholder="Search" aria-label="Search" name="search_data">
        <input type="submit" value="Go" class="btn btn-sm bg-info text-white" name="search_data_product">
    </form>
</div>




<table class="table table-bordered mt-5">
    <thead class="bg-info">
        <tr>
            <th>Product ID</th>
            <th>Product Title</th>
            <th>Product Image</th>
            <th>Product Price</th>
            <th>Total Sold</th>
            <th>Stock</th>
            <th>Edit</th>
            <th>Delete</th>
        </tr>
    </thead>
    <tbody class="bg-secondary text-light">
<?php
while ($row = mysqli_fetch_assoc($result)) {
    $number++;
    $product_id = $row['product_id'];
    $product_title = $row['product_title'];
    $product_image1 = $row['product_image1'];
    $product_price = $row['product_price'];
    $product_stock = $row['product_stock'];

    // Calculate total sold
    $get_total_sold = "SELECT COALESCE(SUM(quantity), 0) AS total_sold 
                       FROM order_pending 
                       WHERE product_id = $product_id 
                       AND order_status = 'paid'";
    $result_total_sold = mysqli_query($con, $get_total_sold);
    $total_sold = 0;

    if ($result_total_sold) {
        $row_sold = mysqli_fetch_assoc($result_total_sold);
        $total_sold = $row_sold['total_sold'];
    }

    // Update the total_sold in the database
    $update_total_sold = "UPDATE products SET total_sold = $total_sold WHERE product_id = $product_id";
    mysqli_query($con, $update_total_sold);

    // Refresh stock value
    $get_product_stock = "SELECT product_stock FROM products WHERE product_id = $product_id";
    $result_product_stock = mysqli_query($con, $get_product_stock);
    if ($result_product_stock) {
        $row_stock = mysqli_fetch_assoc($result_product_stock);
        $product_stock = $row_stock['product_stock'];
    }
?>
    <tr class="text-center">
        <td><?php echo $number; ?></td>
        <td><?php echo $product_title; ?></td>
        <td>
            <img src='./product_images/<?php echo $product_image1; ?>' class='product_img' style="width: 100px; height: 100px; object-fit: cover;" />
        </td>
        <td><?php echo $product_price; ?>/-</td>
        <td><?php echo $total_sold; ?></td>
        <td><?php echo $product_stock; ?></td>
        <td>
            <a href="index.php?edit_products=<?php echo $product_id; ?>" class="fa-solid fa-pen-to-square"></a>
        </td>
        <td>
            <a href="#" data-toggle="modal" data-target="#modal<?php echo $product_id; ?>">
                <i class='fa-solid fa-trash'></i>
            </a>
            <div class="modal fade" id="modal<?php echo $product_id; ?>" tabindex="-1" role="dialog" aria-labelledby="modalLabel<?php echo $product_id; ?>" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-body">
                            <h4>Are you sure you want to delete this?</h4>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">
                                <a href="./index.php?view_products" class='text-light text-decoration-none'>No</a>
                            </button>
                            <button type="button" class="btn btn-primary">
                                <a href='index.php?delete_product=<?php echo $product_id; ?>' class='text-light text-decoration-none'>Yes</a>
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

<!-- Pagination -->
<div class="d-flex justify-content-end mt-3">
    <?php if ($page > 1) { ?>
        <a href="index.php?view_products&page=<?php echo $page - 1; ?>" class="btn btn-primary ml-2">Previous</a>
    <?php } ?>
    <?php if ($page < $total_pages) { ?>
        <a href="index.php?view_products&page=<?php echo $page + 1; ?>" class="btn btn-primary ml-2">Next</a>
    <?php } ?>
</div>
