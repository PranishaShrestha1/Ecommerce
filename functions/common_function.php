<?php
//getting products
function getproducts(){
    global $con;
    //condition to check isset or not
    if(!isset($_GET['category'])){
        if(!isset($_GET['brand'])){
    $select_query="Select * from `products` order by rand() LIMIT 0,9";
   $result_query= mysqli_query($con,$select_query);
   echo "<style>
   .card {
       height: 100%;
   }
        </style>";
   while($row = mysqli_fetch_assoc($result_query)){
    $product_id = $row['product_id'];
    $product_title = $row['product_title'];
    $product_description = $row['product_description'];
    $product_image1 = $row['product_image1'];
    $product_price = $row['product_price'];
    $category_id = $row['category_id'];
    $brand_id = $row['brand_id'];

    // Fetch product stock from the products table
    $product_stock_query = "SELECT product_stock FROM products WHERE product_id = '$product_id'";
    $product_stock_result = mysqli_query($con, $product_stock_query);
    $product_stock_row = mysqli_fetch_assoc($product_stock_result);
    $product_stock = $product_stock_row['product_stock'];
    if ($product_stock > 0) {
      echo "<div class='col-md-4 mb-2'>
      <div class='card'>
          <img src='./admin_area/product_images/$product_image1' class='card-img-top' alt='$product_title'>
          <div class='card-body'>
              <h5 class='card-title'>$product_title</h5>
              <p class='card-text'>$product_description</p>
              <p class='card-text'>Price: Rs. $product_price/-</p>
              <p class='card-text'>Stock: $product_stock available</p>

              <div class='d-flex gap-2'>
                  <form method='GET' action='index.php'>
                      <input type='hidden' name='add_to_cart' value='$product_id'>
                      <input type='number' name='quantity' min='1' max='$product_stock' value='1' style='width: 50px;'>
                      <button type='submit' class='btn btn-info'>Add to cart</button>
                  </form>

                  <a href='product_details.php?product_id=$product_id' class='btn btn-secondary'>View More</a>
              </div>
          </div>
      </div>
      </div>";
  }
}
}
}
}

//getting all products
function get_all_products(){
    global $con;
    //condition to check isset or not
    if(!isset($_GET['category'])){
        if(!isset($_GET['brand'])){
    $select_query="Select * from `products` order by rand()";
   $result_query= mysqli_query($con,$select_query);
      echo "<style>
   .card {
       height: 100%;
   }
        </style>";
   //$row= mysqli_fetch_assoc($result_query);
   //echo $row['product_title'];
   while($row = mysqli_fetch_assoc($result_query)){
    $product_id = $row['product_id'];
    $product_title = $row['product_title'];
    $product_description = $row['product_description'];
    $product_image1 = $row['product_image1'];
    $product_price = $row['product_price'];
    $category_id = $row['category_id'];
    $brand_id = $row['brand_id'];
  
    // Fetch product stock from the products table
    $product_stock_query = "SELECT product_stock FROM products WHERE product_id = '$product_id'";
    $product_stock_result = mysqli_query($con, $product_stock_query);
    $product_stock_row = mysqli_fetch_assoc($product_stock_result);
    $product_stock = $product_stock_row['product_stock'];
    if ($product_stock > 0) {
      echo "<div class='col-md-4 mb-2'>
      <div class='card'>
          <img src='./admin_area/product_images/$product_image1' class='card-img-top' alt='$product_title'>
          <div class='card-body'>
              <h5 class='card-title'>$product_title</h5>
              <p class='card-text'>$product_description</p>
              <p class='card-text'>Price: Rs. $product_price/-</p>
              <p class='card-text'>Stock: $product_stock available</p>

              <div class='d-flex gap-2'>
                  <form method='GET' action='index.php'>
                      <input type='hidden' name='add_to_cart' value='$product_id'>
                      <input type='number' name='quantity' min='1' max='$product_stock' value='1' style='width: 50px;'>
                      <button type='submit' class='btn btn-info'>Add to cart</button>
                  </form>

                  <a href='product_details.php?product_id=$product_id' class='btn btn-secondary'>View More</a>
              </div>
          </div>
      </div>
      </div>";
  }
}
}
}
}

// getting unique categories
function get_unique_categories(){
    global $con;
 //condition to check isset or not
    if(isset($_GET['category'])){
        $category_id=$_GET['category'];
    $select_query="Select * from `products` where category_id=$category_id";
    $result_query= mysqli_query($con,$select_query);
    $num_of_rows= mysqli_num_rows($result_query);
    if($num_of_rows==0){
        echo "<h2 class='text-center text-danger'>No stock for this category!</h2>";
    }
   //$row= mysqli_fetch_assoc($result_query);
   //echo $row['product_title'];
   echo "<style>
   .card {
       height: 100%;
   }
        </style>";
   while($row = mysqli_fetch_assoc($result_query)){
    $product_id = $row['product_id'];
    $product_title = $row['product_title'];
    $product_description = $row['product_description'];
    $product_image1 = $row['product_image1'];
    $product_price = $row['product_price'];
    $category_id = $row['category_id'];
    $brand_id = $row['brand_id'];

    // Fetch product stock from the products table
    $product_stock_query = "SELECT product_stock FROM products WHERE product_id = '$product_id'";
    $product_stock_result = mysqli_query($con, $product_stock_query);
    $product_stock_row = mysqli_fetch_assoc($product_stock_result);
    $product_stock = $product_stock_row['product_stock'];
    if ($product_stock > 0) {
      echo "<div class='col-md-4 mb-2'>
      <div class='card'>
          <img src='./admin_area/product_images/$product_image1' class='card-img-top' alt='$product_title'>
          <div class='card-body'>
              <h5 class='card-title'>$product_title</h5>
              <p class='card-text'>$product_description</p>
              <p class='card-text'>Price: Rs. $product_price/-</p>
              <p class='card-text'>Stock: $product_stock available</p>

              <div class='d-flex gap-2'>
                  <form method='GET' action='index.php'>
                      <input type='hidden' name='add_to_cart' value='$product_id'>
                      <input type='number' name='quantity' min='1' max='$product_stock' value='1' style='width: 50px;'>
                      <button type='submit' class='btn btn-info'>Add to cart</button>
                  </form>

                  <a href='product_details.php?product_id=$product_id' class='btn btn-secondary'>View More</a>
              </div>
          </div>
      </div>
      </div>";
  }
}
}
}

// getting unique brands
function get_unique_brands(){
    global $con;
    //condition to check isset or not
    if(isset($_GET['brand'])){
        $brand_id=$_GET['brand'];
    $select_query="Select * from `products` where brand_id=$brand_id";
    $result_query= mysqli_query($con,$select_query);
    $num_of_rows= mysqli_num_rows($result_query);
    if($num_of_rows==0){
        echo "<h2 class='text-center text-danger'>This brand is not available for service!</h2>";
    }
    echo "<style>
    .card {
        height: 100%;
    }
         </style>";
    while($row = mysqli_fetch_assoc($result_query)){
      $product_id = $row['product_id'];
      $product_title = $row['product_title'];
      $product_description = $row['product_description'];
      $product_image1 = $row['product_image1'];
      $product_price = $row['product_price'];
      $category_id = $row['category_id'];
      $brand_id = $row['brand_id'];

      // Fetch product stock from the products table
      $product_stock_query = "SELECT product_stock FROM products WHERE product_id = '$product_id'";
      $product_stock_result = mysqli_query($con, $product_stock_query);
      $product_stock_row = mysqli_fetch_assoc($product_stock_result);
      $product_stock = $product_stock_row['product_stock'];
      if ($product_stock > 0) {
        echo "<div class='col-md-4 mb-2'>
        <div class='card'>
            <img src='./admin_area/product_images/$product_image1' class='card-img-top' alt='$product_title'>
            <div class='card-body'>
                <h5 class='card-title'>$product_title</h5>
                <p class='card-text'>$product_description</p>
                <p class='card-text'>Price: Rs. $product_price/-</p>
                <p class='card-text'>Stock: $product_stock available</p>

                <div class='d-flex gap-2'>
                    <form method='GET' action='index.php'>
                        <input type='hidden' name='add_to_cart' value='$product_id'>
                        <input type='number' name='quantity' min='1' max='$product_stock' value='1' style='width: 50px;'>
                        <button type='submit' class='btn btn-info'>Add to cart</button>
                    </form>

                    <a href='product_details.php?product_id=$product_id' class='btn btn-secondary'>View More</a>
                </div>
            </div>
        </div>
        </div>";
    }
  }
}
}

//displaying brands in sidenav
function getbrands(){
    global $con;
    $select_brands= "SELECT * FROM `brands`";
      $result_brands= mysqli_query($con,$select_brands);
     while( $row_data= mysqli_fetch_assoc($result_brands)){
      $brand_title= $row_data['brand_title'];
      $brand_id= $row_data['brand_id'];
     echo "  <li class='nav-item'>
        <a href='index.php?brand=$brand_id' class='nav-link text-light'>$brand_title</a>
      </li>";
     }
}

//displaying categories in sidenav
function getcategories(){
    global $con;
    $select_categories= "SELECT * FROM `categories`";
    $result_categories= mysqli_query($con,$select_categories);
   while( $row_data= mysqli_fetch_assoc($result_categories)){
    $category_title= $row_data['category_title'];
    $category_id= $row_data['category_id'];
   echo "  <li class='nav-item'>
      <a href='index.php?category=$category_id' class='nav-link text-light'>$category_title</a>
    </li>";
   }
}

//searching products function
function search_product(){
  global $con;
  if(isset($_GET['search_data_product'])){
    $search_data_value=$_GET['search_data'];
    $search_query="Select * from `products` where product_keywords like '%$search_data_value%'";
   $result_query= mysqli_query($con,$search_query);
   $num_of_rows= mysqli_num_rows($result_query);
   echo "<style>
   .card {
       height: 100%;
   }
        </style>";
   if($num_of_rows==0){
       echo "<h2 class='text-center text-danger'>No match found</h2>";
   }
   while($row = mysqli_fetch_assoc($result_query)){
    $product_id = $row['product_id'];
    $product_title = $row['product_title'];
    $product_description = $row['product_description'];
    $product_image1 = $row['product_image1'];
    $product_price = $row['product_price'];
    $category_id = $row['category_id'];
    $brand_id = $row['brand_id'];

    // Fetch product stock from the products table
    $product_stock_query = "SELECT product_stock FROM products WHERE product_id = '$product_id'";
    $product_stock_result = mysqli_query($con, $product_stock_query);
    $product_stock_row = mysqli_fetch_assoc($product_stock_result);
    $product_stock = $product_stock_row['product_stock'];
    if ($product_stock > 0) {
      echo "<div class='col-md-4 mb-2'>
      <div class='card'>
          <img src='./admin_area/product_images/$product_image1' class='card-img-top' alt='$product_title'>
          <div class='card-body'>
              <h5 class='card-title'>$product_title</h5>
              <p class='card-text'>$product_description</p>
              <p class='card-text'>Price: Rs. $product_price/-</p>
              <p class='card-text'>Stock: $product_stock available</p>

              <div class='d-flex gap-2'>
                  <form method='GET' action='index.php'>
                      <input type='hidden' name='add_to_cart' value='$product_id'>
                      <input type='number' name='quantity' min='1' max='$product_stock' value='1' style='width: 50px;'>
                      <button type='submit' class='btn btn-info'>Add to cart</button>
                  </form>

                  <a href='product_details.php?product_id=$product_id' class='btn btn-secondary'>View More</a>
              </div>
          </div>
      </div>
      </div>";
  }
}
}
}


//view detail function
function view_details(){
    global $con;
    echo "<div class='mt-4'></div>"; 

    if(isset($_GET['product_id'])){
        if(!isset($_GET['category'])){
            if(!isset($_GET['brand'])){
                $product_id = $_GET['product_id'];

                $select_query = "SELECT * FROM `products` WHERE product_id = $product_id";
                $result_query = mysqli_query($con, $select_query);

                while($row = mysqli_fetch_assoc($result_query)){
                    $product_id = $row['product_id'];
                    $product_title = $row['product_title'];
                    $product_description = $row['product_description'];
                    $product_image1 = $row['product_image1'];
                    $product_image2 = $row['product_image2'];
                    $product_image3 = $row['product_image3'];
                    $product_price = $row['product_price'];
                    $category_id = $row['category_id'];
                    $brand_id = $row['brand_id'];

                    // Fetch brand title using brand_id
                    $brand_query = "SELECT brand_title FROM `brands` WHERE brand_id = $brand_id";
                    $brand_result = mysqli_query($con, $brand_query);
                    $brand_title = "";
                    if($brand_row = mysqli_fetch_assoc($brand_result)){
                        $brand_title = $brand_row['brand_title'];
                    }

                    // Fetch product stock
                    $stock_query = "SELECT product_stock FROM `products` WHERE product_id = $product_id";
                    $stock_result = mysqli_query($con, $stock_query);
                    $stock_row = mysqli_fetch_assoc($stock_result);
                    $product_stock = $stock_row['product_stock'];

                    echo "
                    <div class='col-md-4 mb-2'>
                        <div class='card'>
                            <img src='./admin_area/product_images/$product_image1' class='card-img-top' alt='$product_title'>
                            <div class='card-body'>
                                <h5 class='card-title'>$product_title</h5>
                                <p class='card-text'>$product_description</p>
                                <p class='card-text'><strong>Brand:</strong> $brand_title</p>
                                <p class='card-text'>Price: Rs. $product_price/-</p>
                                <p class='card-text'>Stock: $product_stock available</p>";

                    if ($product_stock > 0) {
                        echo "
                                <form method='GET' action='index.php' class='mb-2'>
                                    <input type='hidden' name='add_to_cart' value='$product_id'>
                                    <div class='d-flex align-items-center gap-2'>
                                        <input type='number' name='quantity' min='1' max='$product_stock' value='1' style='width: 60px;'>
                                        <button type='submit' class='btn btn-info'>Add to cart</button>
                                        <a href='index.php' class='btn btn-secondary'>Go Home</a>
                                    </div>
                                </form>";
                    } else {
                        echo "
                                <p class='text-danger'>Out of Stock</p>
                                <a href='index.php' class='btn btn-secondary'>Go Home</a>";
                    }

                    echo "
                            </div>
                        </div>
                    </div>";
                    
                    // Display additional images if available
                    if (!empty($product_image2) || !empty($product_image3)) {
                        echo "
                        <div class='col-md-8'>
                            <div class='row'>
                                <div class='col-md-12'>
                                    <h4 class='text-center text-info mb-5'>Images</h4>
                                </div>";

                        if (!empty($product_image2)) {
                            echo "
                            <div class='col-md-6 mb-3'>
                                <img src='./admin_area/product_images/$product_image2' class='card-img-top' alt='$product_title'>
                            </div>";
                        }

                        if (!empty($product_image3)) {
                            echo "
                            <div class='col-md-6 mb-3'>
                                <img src='./admin_area/product_images/$product_image3' class='card-img-top' alt='$product_title'>
                            </div>";
                        }

                        echo "
                            </div>
                        </div>";
                    }
                }
            }
        }
    }
}


//cart function
function cart() {
    if(isset($_GET['add_to_cart'])) {
        global $con;
        
        // Ensure the user is logged in
        if(isset($_SESSION['user_id'])) {
            $user_id = $_SESSION['user_id'];
        } else {
            // Store intended cart action
            $_SESSION['pending_cart'] = $_GET['add_to_cart'];
            $_SESSION['pending_quantity'] = isset($_GET['quantity']) ? $_GET['quantity'] : 1;

            // Redirect to login page
            echo "<script>window.open('./users_area/user_login.php','_self')</script>";
            return;
        }

        $get_product_id = $_GET['add_to_cart'];
        $quantity = isset($_GET['quantity']) ? $_GET['quantity'] : 1;

        // Fetch product stock from the products table
        $product_stock_query = "SELECT product_stock FROM products WHERE product_id = '$get_product_id'";
        $product_stock_result = mysqli_query($con, $product_stock_query);
        $product_stock_row = mysqli_fetch_assoc($product_stock_result);
        $product_stock = $product_stock_row['product_stock'];

        // Ensure that quantity does not exceed available stock
        if($quantity > $product_stock) {
            $quantity = $product_stock;
        }

        // Check if the product already exists in the cart for the logged-in user
        $select_query = "SELECT * FROM `cart_details` WHERE user_id = '$user_id' AND product_id ='$get_product_id'";
        $result_query = mysqli_query($con, $select_query);
        $num_of_rows = mysqli_num_rows($result_query);

        if($num_of_rows > 0) {
            // If item exists, update quantity
            $update_query = "UPDATE `cart_details` SET quantity = quantity + $quantity WHERE user_id = '$user_id' AND product_id = '$get_product_id'";
            mysqli_query($con, $update_query);
        } else {
            // If item is not in cart, insert it
            $insert_query = "INSERT INTO `cart_details` (product_id, user_id, quantity) VALUES ('$get_product_id', '$user_id', '$quantity')";
            mysqli_query($con, $insert_query); 
        }

        // Redirect back to index
        echo "<script>window.open('index.php','_self')</script>";
    }
}

function cart_item() {
    global $con;

    // Check if the user is logged in
    if(isset($_SESSION['user_id'])) {
        $user_id = $_SESSION['user_id']; 

        // Select cart items for the logged-in user
        $select_query = "SELECT * FROM `cart_details` WHERE user_id = '$user_id'";
        $result_query = mysqli_query($con, $select_query);
        $count_cart_items = mysqli_num_rows($result_query);
        echo $count_cart_items;
    } else {
        echo 0;
    }
}

  //get user order details
  function get_user_order_details(){
    global $con;
    $username=$_SESSION['username'];
    $get_details="Select * from `user_table` where username='$username'";
    $result_query= mysqli_query($con,$get_details);
    while($row_query=mysqli_fetch_array($result_query)){
      $user_id=$row_query['user_id'];
      if(!isset($_GET['edit_account'])){
          if(!isset($_GET['my_orders'])){
            if(!isset($_GET['delete_account'])){
              $get_orders="Select * from `user_orders` where user_id=$user_id and order_status='pending'";
              $result_orders_query= mysqli_query($con,$get_orders);
              $row_count=mysqli_num_rows($result_orders_query);
              if ($row_count > 0) {
                echo "<h3 class='text-center text-success mt-5 mb-2'>You have <span class='text-danger'>$row_count</span> pending orders</h3><p class='text-center'><a href='profile.php?my_orders'class='text-dark'>Order Details</a></p>";
            }else{
              echo "<h3 class='text-center text-success mt-5 mb-2'>You have zero pending order</h3><p class='text-center'><a href='../index.php'class='text-dark'>Explore Products</a></p>"; 
            }
            }
          }
      }
    }
  }

//show recommendation
function show_recommended_products($product_id) {
    global $con;
    
    // Get the current product details
    $select_query = "SELECT * FROM `products` WHERE product_id = $product_id";
    $result_query = mysqli_query($con, $select_query);
    $product = mysqli_fetch_assoc($result_query);

    // Extract product details
    $current_category_id = $product['category_id'];
    $current_price = (float)$product['product_price'];

    // Select all products except the current one
    $select_all_query = "SELECT * FROM `products` WHERE product_id != $product_id AND category_id = $current_category_id";
    $result_all_query = mysqli_query($con, $select_all_query);

    $recommendations = [];

    while ($row = mysqli_fetch_assoc($result_all_query)) {
        $product_id = $row['product_id'];
        $product_title = $row['product_title'];
        $product_description = $row['product_description'];
        $product_image1 = $row['product_image1'];
        $product_price = (float)$row['product_price'];

        // Create feature vectors
        $vector1 = [$current_category_id, $current_price];
        $vector2 = [$row['category_id'], $product_price];

        // Calculate cosine similarity
        $dot_product = $vector1[0] * $vector2[0] + $vector1[1] * $vector2[1];
        $magnitude1 = sqrt($vector1[0] ** 2 + $vector1[1] ** 2);
        $magnitude2 = sqrt($vector2[0] ** 2 + $vector2[1] ** 2);

        $similarity = ($magnitude1 == 0 || $magnitude2 == 0) ? 0 : $dot_product / ($magnitude1 * $magnitude2);

        // Store product with similarity score
        $recommendations[] = [
            'product_id' => $product_id,
            'product_title' => $product_title,
            'product_description' => $product_description,
            'product_image1' => $product_image1,
            'product_price' => $product_price,
            'similarity' => $similarity
        ];
    }

    // Sort recommendations by similarity in descending order
    usort($recommendations, function ($a, $b) {
        return $b['similarity'] <=> $a['similarity'];
    });

    // Limit the recommendations to 5 products
    $recommendations = array_slice($recommendations, 0, 5);

    // Display recommended products
    echo "<div class='container py-5'>";
    echo "<h3 class='text-center mb-4'>You may also like</h3>";
    echo "<div class='recommended-slider'>";

    foreach ($recommendations as $product) {
        echo "
        <div class='recommended-item'>
            <div class='card'>
                <img src='./admin_area/product_images/{$product['product_image1']}' class='card-img-top' alt='{$product['product_title']}'>
                <div class='card-body'>
                    <h5 class='card-title'>{$product['product_title']}</h5>
                    <p class='card-text'>Price: Rs. {$product['product_price']}/-</p>
                    <a href='index.php?add_to_cart={$product['product_id']}' class='btn btn-info'>Add to Cart</a>
                    <a href='product_details.php?product_id={$product['product_id']}' class='btn btn-secondary'>View More</a>
                </div>
            </div>
        </div>";
    }

    echo "</div>";
    echo "</div>";
}


  //home recommendation
  function cosine_similarity($vector1, $vector2) {
    $dot_product = 0;
    $magnitude1 = 0;
    $magnitude2 = 0;

    foreach ($vector1 as $key => $value) {
        $dot_product += $value * $vector2[$key];
        $magnitude1 += $value * $value;
        $magnitude2 += $vector2[$key] * $vector2[$key];
    }

    if ($magnitude1 == 0 || $magnitude2 == 0) {
        return 0;
    }

    return $dot_product / (sqrt($magnitude1) * sqrt($magnitude2));
}

function get_recommendations($user_id) {
    global $con;
    if (!$user_id) {
        // If no user is logged in, show random products
        $recommended_query = "SELECT * FROM products ORDER BY RAND() LIMIT 5";
    } else {
        // Get the user's most recently purchased product
        $query = "SELECT product_id FROM order_pending WHERE user_id = '$user_id' ORDER BY date DESC LIMIT 1";
        $result = mysqli_query($con, $query);
        if (mysqli_num_rows($result) > 0) {
            $row = mysqli_fetch_assoc($result);
            $product_id = $row['product_id'];
            // Get features of that purchased product
            $product_query = "SELECT category_id, brand_id, product_price FROM products WHERE product_id = '$product_id'";
            $product_result = mysqli_query($con, $product_query);
            $purchased_product = mysqli_fetch_assoc($product_result);
            if ($purchased_product) {
                $category_id = $purchased_product['category_id'];
                $brand_id = $purchased_product['brand_id'];
                $price = $purchased_product['product_price'];
                // Fetch all other products (no category restriction)
                $products_query = "SELECT product_id, category_id, brand_id, product_price FROM products WHERE product_id != '$product_id'";
                $products_result = mysqli_query($con, $products_query);
                $recommendations = [];
                while ($product = mysqli_fetch_assoc($products_result)) {
                    // Feature vectors
                    $vector1 = [
                        (float) $purchased_product['category_id'],
                        (float) $purchased_product['brand_id'],
                        (float) $purchased_product['product_price']
                    ];
                    $vector2 = [
                        (float) $product['category_id'],
                        (float) $product['brand_id'],
                        (float) $product['product_price']
                    ];
                    // Calculate cosine similarity
                    $similarity = cosine_similarity($vector1, $vector2);
                    $recommendations[] = [
                        'product_id' => $product['product_id'],
                        'similarity' => $similarity
                    ];
                }

                // Sort by similarity
                usort($recommendations, function ($a, $b) {
                    return $b['similarity'] <=> $a['similarity'];
                });

                // Top 5 recommended product IDs
                $recommended_ids = array_slice(array_column($recommendations, 'product_id'), 0, 5);

                if (!empty($recommended_ids)) {
                    $recommended_query = "SELECT * FROM products WHERE product_id IN (" . implode(',', $recommended_ids) . ")";
                } else {
                    $recommended_query = "SELECT * FROM products ORDER BY RAND() LIMIT 5";
                }

            } else {
                $recommended_query = "SELECT * FROM products ORDER BY RAND() LIMIT 5";
            }
        } else {
            $recommended_query = "SELECT * FROM products ORDER BY RAND() LIMIT 5";
        }
    }

    // Fetch and display recommendations
    $recommended_result = mysqli_query($con, $recommended_query);

    echo "<h3 class='text-center'>Recommended for You</h3>";
    echo "<div class='row justify-content-center'>";

    while ($product = mysqli_fetch_assoc($recommended_result)) {
        echo "
        <div class='col-lg-2 col-md-3 col-sm-4 col-6 mb-3'> 
            <div class='card shadow-sm' style='border-radius: 10px;'> 
                <img src='./admin_area/product_images/{$product['product_image1']}' class='card-img-top' style='height: 120px; object-fit: cover; border-top-left-radius: 10px; border-top-right-radius: 10px;' alt='{$product['product_title']}'>
                <div class='card-body p-2 text-center'>
                    <h6 class='card-title text-truncate' style='font-size: 14px;'>{$product['product_title']}</h6>
                    <p class='card-text mb-1' style='font-size: 12px;'>Rs. {$product['product_price']}/-</p>
                    <a href='index.php?add_to_cart={$product['product_id']}' class='btn btn-sm btn-info'>Add to cart</a>
                    <a href='product_details.php?product_id={$product['product_id']}' class='btn btn-sm btn-secondary'>View More</a>
                </div>
            </div>
        </div>";
    }
    echo "</div>";
}


  ?>
  

