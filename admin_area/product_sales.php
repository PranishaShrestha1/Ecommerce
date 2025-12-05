<?php
include('../includes/connect.php');

// Get sales data from the products table
$get_sales_data_products = "SELECT product_title, total_sold FROM products ORDER BY total_sold DESC";
$result_sales_data_products = mysqli_query($con, $get_sales_data_products);

if (!$result_sales_data_products) {
    die("Error fetching sales data: " . mysqli_error($con));
}

$product_titles_products = [];
$total_sold_products = [];
$hot_seller_products = null;
$least_popular_products = null;

while ($row = mysqli_fetch_assoc($result_sales_data_products)) {
    $product_titles_products[] = $row['product_title'];
    $total_sold_products[] = $row['total_sold'];

    // Find the hot seller and least popular products
    if ($hot_seller_products === null || $row['total_sold'] > $hot_seller_products['total_sold']) {
        $hot_seller_products = $row;
    }
    if ($least_popular_products === null || $row['total_sold'] < $least_popular_products['total_sold']) {
        $least_popular_products = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sales Overview</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }
        h3 {
            text-align: center;
            color: #28a745;
        }
        .charts-container {
            display: flex;
            justify-content: center;
            margin: 20px;
        }
        .box {
            border: 2px solid #28a745;
            border-radius: 5px;
            padding: 15px;
            margin: 20px 0;
            background-color: #f8f9fa;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            width: 80%; 
        }
        .box h4 {
            margin-bottom: 10px;
            color: #007bff;
        }
        canvas {
            display: block;
            margin: 0 auto;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            font-size: 14px;
        }
        table, th, td {
            border: 1px solid #28a745;
        }
        th, td {
            padding: 5px;
            text-align: left;
        }
        .table-container {
            display: flex;
            justify-content: center;
            margin: 20px;
        }
        .table-box {
            width: 80%; 
            border: 2px solid #28a745;
            border-radius: 5px;
            padding: 15px;
            background-color: #f8f9fa;
        }
    </style>
</head>
<body>
    <h3>Product Sales Overview</h3>

    <div class="charts-container">
        <!-- Product Sales Line Chart -->
        <div class="box">
            <canvas id="productSalesChart" width="800" height="400"></canvas> 
        </div>
    </div>

    <!-- Hot and Least Popular Products Table for Product Sales -->
    <div class="table-container">
        <div class="table-box">
            <h4>Product Sales</h4>
            <table>
                <thead>
                    <tr>
                        <th>Type</th>
                        <th>Product Name</th>
                        <th>Total Sold</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Hot Seller</td>
                        <td><?php echo $hot_seller_products['product_title']; ?></td>
                        <td><?php echo $hot_seller_products['total_sold']; ?></td>
                    </tr>
                    <tr>
                        <td>Least Popular</td>
                        <td><?php echo $least_popular_products['product_title']; ?></td>
                        <td><?php echo $least_popular_products['total_sold']; ?></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <script>
        // Prepare data for the Chart.js graph for the products table
        const productTitles = <?php echo json_encode($product_titles_products); ?>;
        const totalSoldProducts = <?php echo json_encode($total_sold_products); ?>;

        const productCtx = document.getElementById('productSalesChart').getContext('2d');
        const productSalesChart = new Chart(productCtx, {
            type: 'line',
            data: {
                labels: productTitles,
                datasets: [{
                    label: 'Total Sold (Products)',
                    data: totalSoldProducts,
                    borderColor: 'rgba(75, 192, 192, 1)',
                    backgroundColor: 'rgba(75, 192, 192, 0.4)',
                    borderWidth: 4,
                    pointRadius: 5,
                    pointBackgroundColor: 'rgba(75, 192, 192, 1)',
                    pointBorderColor: 'rgba(0, 0, 0, 0.5)',
                    tension: 0.3
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        labels: {
                            font: {
                                size: 14,
                                weight: 'bold'
                            }
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(tooltipItem) {
                                return 'Total Sold: ' + tooltipItem.raw;
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        title: {
                            display: true,
                            text: 'Products',
                            font: {
                                size: 14,
                                weight: 'bold'
                            }
                        },
                        ticks: {
                            font: {
                                size: 12
                            }
                        }
                    },
                    y: {
                        title: {
                            display: true,
                            text: 'Units Sold',
                            font: {
                                size: 14,
                                weight: 'bold'
                            }
                        },
                        ticks: {
                            font: {
                                size: 12
                            },
                            beginAtZero: true
                        }
                    }
                }
            }
        });
    </script>
</body>
</html>
