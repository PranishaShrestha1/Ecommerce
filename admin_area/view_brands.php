<h3 class="text-center text-success">All Brands</h3>
<table class="table table-bordered mt-5">
    <thead class="bg-info">
        <tr class="text-center">
            <th>S.No</th>
            <th>Brand title</th>
            <th>Edit</th>
            <th>Delete</th>
        </tr>
    </thead>
    <tbody class="bg-secondary text-light">
        <?php
        $select_cat="Select * from `brands`";
        $result=mysqli_query($con,$select_cat);
        $number=0;
        while($row=mysqli_fetch_assoc($result)){
            $brand_id=$row['brand_id'];
            $brand_title=$row['brand_title'];
            $number++;
        ?>
        <tr class="text-center">
            <td><?php echo $number; ?></td>
            <td>
                <a href='index.php?view_brand_products=<?php echo $brand_id; ?>' class='text-dark text-decoration-none'>
                    <?php echo $brand_title; ?>
                </a>
            </td>
            <td>
                <a href='index.php?edit_brands=<?php echo $brand_id; ?>' class='fa-solid fa-pen-to-square'></a>
            </td>
            <td>
                <!-- Unique modal ID -->
                <a href="#" data-toggle="modal" data-target="#modal<?php echo $brand_id; ?>">
                    <i class='fa-solid fa-trash'></i>
                </a>
                <!-- Modal for this specific row -->
                <div class="modal fade" id="modal<?php echo $brand_id; ?>" tabindex="-1" role="dialog" aria-labelledby="modalLabel<?php echo $brand_id; ?>" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <div class="modal-body">
                                <h4>Are you sure you want to delete this?</h4>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                                    <a href="./index.php?view_brands" class='text-light text-decoration-none'>No</a>
                                </button>
                                <button type="button" class="btn btn-primary">
                                    <a href='index.php?delete_brands=<?php echo $brand_id; ?>' class='text-light text-decoration-none'>Yes</a>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </td>
        </tr>
        <?php
        }
        ?>
    </tbody>
</table>


