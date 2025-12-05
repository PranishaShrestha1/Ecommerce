<h3 class="text-center text-success">All Users</h3>
<table class="table table-bordered mt-5">
    <thead class="bg-info">
    <?php
    $get_users = "Select * from `user_table`";
    $result = mysqli_query($con, $get_users);
    $row_count = mysqli_num_rows($result);

    if ($row_count == 0) {
        echo "<h2 class='text-danger text-center mt-5'>No Users yet</h2>";
    } else {
        echo "<tr>
                <th>S.No</th>
                <th>Username</th>
                <th>User Email</th>
                <th>User Image</th>
                <th>User Address</th>
                <th>User Mobile</th>
                <th>Delete</th>
            </tr>
        </thead>
        <tbody class='bg-secondary'>";
        $number = 0;
        while ($row_data = mysqli_fetch_assoc($result)) {
            $user_id = $row_data['user_id'];
            $username = $row_data['username'];
            $user_email = $row_data['user_email'];
            $user_image = $row_data['user_image'];
            $user_address = $row_data['user_address'];
            $user_mobile = $row_data['user_mobile'];
            $number++;
    ?>
            <tr class="text-center">
                <td><?php echo $number; ?></td>
                <td><?php echo $username; ?></td>
                <td><?php echo $user_email; ?></td>
                <td>
                    <img src='../users_area/user_images/<?php echo $user_image; ?>' alt='<?php echo $username; ?>' class='product_img' style="width: 100px; height: 100px; object-fit: cover;" />
                </td>
                <td><?php echo $user_address; ?></td>
                <td><?php echo $user_mobile; ?></td>
                <td>
                    <!-- Unique modal ID -->
                    <a href="#" data-toggle="modal" data-target="#modal<?php echo $user_id; ?>">
                        <i class='fa-solid fa-trash'></i>
                    </a>
                    <!-- Modal for this specific user -->
                    <div class="modal fade" id="modal<?php echo $user_id; ?>" tabindex="-1" role="dialog" aria-labelledby="modalLabel<?php echo $user_id; ?>" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-body">
                                    <h4>Are you sure you want to delete this?</h4>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                                        <a href="./index.php?list_users" class='text-light text-decoration-none'>No</a>
                                    </button>
                                    <button type="button" class="btn btn-primary">
                                        <a href='index.php?delete_user=<?php echo $user_id; ?>' class='text-light text-decoration-none'>Yes</a>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </td>
            </tr>
    <?php
        }
    }
    ?>
    </tbody>
</table>
