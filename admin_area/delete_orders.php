<?php
if(isset($_GET['delete_orders'])){
    $delete_orders=$_GET['delete_orders'];
    //echo $delete_id;
    //delete query
    $delete_query="Delete from `user_orders` where order_id=$delete_orders";
    $result=mysqli_query($con,$delete_query);
    if($result){ 
        echo "<script>window.open('./index.php?list_orders','_self')</script>";
        exit();
        }      
}
?>

