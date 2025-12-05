<?php
include('../includes/connect.php');

if(isset($_GET['edit_account'])){
    $user_session_name = $_SESSION['username'];
    $select_query = "SELECT * FROM `user_table` WHERE username='$user_session_name'";
    $result_query = mysqli_query($con, $select_query);
    $row_fetch = mysqli_fetch_assoc($result_query);
    $user_id = $row_fetch['user_id'];
    $username = $row_fetch['username'];
    $user_email = $row_fetch['user_email'];
    $user_address = $row_fetch['user_address'];
    $user_mobile = $row_fetch['user_mobile'];
    $user_image = $row_fetch['user_image'];
}

if(isset($_POST['user_update'])){
    $update_id = $user_id;
    $username = $_POST['user_username'];
    $user_email = $_POST['user_email'];
    $user_address = $_POST['user_address'];
    $user_mobile = $_POST['user_mobile'];
    $user_image = $_FILES['user_image']['name'];
    $user_image_tmp = $_FILES['user_image']['tmp_name'];
    
    if(!empty($user_image)) {
        move_uploaded_file($user_image_tmp, "./user_images/$user_image");
        $image_update_query = ", user_image='$user_image'";
    } else {
        $image_update_query = "";
    }

    // Update query
    $update_data = "UPDATE `user_table` SET username='$username', user_email='$user_email', user_address='$user_address', user_mobile='$user_mobile' $image_update_query WHERE user_id=$update_id";
    $result_query_update = mysqli_query($con, $update_data);
    
    if($result_query_update){
        $_SESSION['username'] = $username; 
        echo "<script>window.open('profile.php','_self');</script>"; 
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Account</title>
</head>
<body>
  <h3 class="text-center text-success mb-4">Edit Account</h3>
  <form action="" method="post" enctype="multipart/form-data">
    <div class="form-outline mb-4">
        <input type="text" class="form-control w-50 m-auto" value="<?php echo $username; ?>" name="user_username" required>
    </div>
    <div class="form-outline mb-4">
        <input type="email" class="form-control w-50 m-auto" value="<?php echo $user_email; ?>" name="user_email" required>
    </div>
    <div class="form-outline mb-4 d-flex w-50 m-auto">
        <input type="file" class="form-control m-auto" name="user_image">
        <img src="./user_images/<?php echo $user_image; ?>" alt="Profile Image" class="edit_image" width="50">
    </div>
    <div class="form-outline mb-4">
        <input type="text" class="form-control w-50 m-auto" value="<?php echo $user_address; ?>" name="user_address" required>
    </div>
    <div class="form-outline mb-4">
        <input type="text" class="form-control w-50 m-auto" value="<?php echo $user_mobile; ?>" name="user_mobile" required>
    </div>
    <input type="submit" value="Update" class="bg-info py-2 px-3 border-0" name="user_update">
  </form>
</body>
</html>
