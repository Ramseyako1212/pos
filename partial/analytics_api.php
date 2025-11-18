<?php
// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 0); // Don't display errors in output

// Start output buffering to catch any errors
ob_start();

try {
    require_once 'config.php';
    
    header('Content-Type: application/json');
    
    $period = isset($_GET['period']) ? $_GET['period'] : 'week';

// Calculate date range
$dateCondition = '';
switch ($period) {
    case 'today':
        $dateCondition = "DATE(created_at) = CURDATE()";
        break;
    case 'week':
        $dateCondition = "created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)";
        break;
    case 'month':
        $dateCondition = "created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)";
        break;
    case 'all':
    default:
        $dateCondition = "1=1";
        break;
}

// Get overall stats
$statsQuery = "
    SELECT 
        COUNT(*) as totalSales,
        COALESCE(SUM(total_amount), 0) as totalRevenue,
        COALESCE(AVG(total_amount), 0) as avgSale
    FROM sales 
    WHERE $dateCondition
";
$result = $conn->query($statsQuery);
$stats = $result->fetch_assoc();

// Get total products sold
$productsQuery = "
    SELECT COALESCE(SUM(si.quantity), 0) as totalProducts
    FROM sale_items si
    JOIN sales s ON si.sale_id = s.id
    WHERE $dateCondition
";
$result = $conn->query($productsQuery);
$productsData = $result->fetch_assoc();
$stats['totalProducts'] = $productsData['totalProducts'];

// Sales Trend (last 7 days or periods)
$trendQuery = "
    SELECT 
        DATE(created_at) as date,
        COUNT(*) as sales,
        SUM(total_amount) as revenue
    FROM sales
    WHERE $dateCondition
    GROUP BY DATE(created_at)
    ORDER BY date ASC
    LIMIT 30
";
$result = $conn->query($trendQuery);
$salesTrend = ['labels' => [], 'data' => []];

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $salesTrend['labels'][] = date('M d', strtotime($row['date']));
        $salesTrend['data'][] = floatval($row['revenue']);
    }
} else {
    // Provide default data if no sales
    $salesTrend['labels'] = ['No Data'];
    $salesTrend['data'] = [0];
}

// Payment Methods Distribution
$paymentQuery = "
    SELECT 
        payment_method,
        COUNT(*) as count,
        SUM(total_amount) as total
    FROM sales
    WHERE $dateCondition
    GROUP BY payment_method
";
$result = $conn->query($paymentQuery);
$paymentMethods = ['labels' => [], 'data' => []];

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $paymentMethods['labels'][] = ucfirst($row['payment_method']);
        $paymentMethods['data'][] = floatval($row['total']);
    }
} else {
    // Provide default data
    $paymentMethods['labels'] = ['No Sales'];
    $paymentMethods['data'] = [0];
}

// Top Selling Products
$topProductsQuery = "
    SELECT 
        p.id,
        p.name,
        p.category,
        p.stock,
        SUM(si.quantity) as quantity,
        SUM(si.subtotal) as revenue
    FROM sale_items si
    JOIN products p ON si.product_id = p.id
    JOIN sales s ON si.sale_id = s.id
    WHERE $dateCondition
    GROUP BY p.id, p.name, p.category, p.stock
    ORDER BY quantity DESC
    LIMIT 10
";
$result = $conn->query($topProductsQuery);
$topProducts = [];
while ($row = $result->fetch_assoc()) {
    $topProducts[] = [
        'id' => $row['id'],
        'name' => $row['name'],
        'category' => $row['category'],
        'stock' => intval($row['stock']),
        'quantity' => intval($row['quantity']),
        'revenue' => floatval($row['revenue'])
    ];
}

// Category Sales
$categoryQuery = "
    SELECT 
        p.category,
        SUM(si.quantity) as quantity,
        SUM(si.subtotal) as revenue
    FROM sale_items si
    JOIN products p ON si.product_id = p.id
    JOIN sales s ON si.sale_id = s.id
    WHERE $dateCondition
    GROUP BY p.category
    ORDER BY revenue DESC
";
$result = $conn->query($categoryQuery);
$categories = ['labels' => [], 'data' => []];

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $categories['labels'][] = $row['category'] ?: 'Uncategorized';
        $categories['data'][] = floatval($row['revenue']);
    }
} else {
    // Provide default data
    $categories['labels'] = ['No Sales'];
    $categories['data'] = [0];
}

// Hourly Sales Distribution
$hourlyQuery = "
    SELECT 
        HOUR(created_at) as hour,
        COUNT(*) as count,
        SUM(total_amount) as total
    FROM sales
    WHERE $dateCondition
    GROUP BY HOUR(created_at)
    ORDER BY hour
";
$result = $conn->query($hourlyQuery);
$hourlySales = ['labels' => [], 'data' => []];
$hourlyData = array_fill(0, 24, 0);

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $hour = intval($row['hour']);
        $hourlyData[$hour] = intval($row['count']);
    }
}

// Format hourly data
for ($i = 0; $i < 24; $i++) {
    $hourlySales['labels'][] = ($i % 12 == 0 ? 12 : $i % 12) . ($i < 12 ? 'AM' : 'PM');
    $hourlySales['data'][] = $hourlyData[$i];
}

// Prepare response
$response = [
    'success' => true,
    'data' => [
        'stats' => [
            'totalSales' => intval($stats['totalSales']),
            'totalRevenue' => floatval($stats['totalRevenue']),
            'avgSale' => floatval($stats['avgSale']),
            'totalProducts' => intval($stats['totalProducts'])
        ],
        'salesTrend' => $salesTrend,
        'paymentMethods' => $paymentMethods,
        'topProducts' => $topProducts,
        'categories' => $categories,
        'hourlySales' => $hourlySales
    ]
];

    // Clear any error output
    ob_end_clean();
    
    // Send response
    echo json_encode($response);
    
} catch (Exception $e) {
    // Clear any previous output
    ob_end_clean();
    
    // Send error response
    header('Content-Type: application/json');
    echo json_encode([
        'success' => false,
        'message' => 'Error: ' . $e->getMessage(),
        'error' => $e->getTrace()
    ]);
}
?>
