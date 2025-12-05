<?php
include('../includes/connect.php');

$get_out_of_stock = "SELECT * FROM products WHERE product_stock = 0";
$result = mysqli_query($con, $get_out_of_stock);
$num_rows = mysqli_num_rows($result);

if ($num_rows > 0) {
    echo '<h3 class="text-center text-danger">Out-of-Stock Products</h3>';
    echo '
    <table class="table table-bordered mt-5">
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
    ';

    while ($row = mysqli_fetch_assoc($result)) {
        $product_id = $row['product_id'];
        $product_title = $row['product_title'];
        $product_image1 = $row['product_image1'];
        $product_price = $row['product_price'];
        $product_stock = $row['product_stock'];

        echo '
        <tr class="text-center">
            <td>' . $product_id . '</td>
            <td>' . $product_title . '</td>
            <td><img src="./product_images/' . $product_image1 . '" class="product_img" style="width: 80px; height: 80px; object-fit: cover;" /></td>
            <td>' . $product_price . '/-</td>
            <td>' . $product_stock . '</td>
            <td><a href="index.php?edit_products=' . $product_id . '" class="fa-solid fa-pen-to-square"></a></td>
            <td>
                <a href="#" data-toggle="modal" data-target="#modal' . $product_id . '"><i class="fa-solid fa-trash"></i></a>
                <div class="modal fade" id="modal' . $product_id . '" tabindex="-1" role="dialog" aria-labelledby="modalLabel' . $product_id . '" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <div class="modal-body">
                                <h4>Are you sure you want to delete this?</h4>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                                    <a href="./index.php?view_products" class="text-light text-decoration-none">No</a>
                                </button>
                                <button type="button" class="btn btn-primary">
                                    <a href="index.php?delete_product=' . $product_id . '" class="text-light text-decoration-none">Yes</a>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </td>
        </tr>';
    }

    echo '</tbody></table>';
} else {
echo '<p class="text-center text-warning mt-5" style="font-size: 1.6rem; font-weight: bold;">No out-of-stock products found.</p>';
}
?>

<div class="text-center mt-3">
    <a href="index.php?view_products" class="btn btn-primary mt-3">← Back to All Products</a>
</div>
