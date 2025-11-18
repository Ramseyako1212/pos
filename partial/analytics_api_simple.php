<?php
// Simple Analytics API - Minimal Version
header('Content-Type: application/json');
error_reporting(0);

try {
    // Connect to database
    $conn = new mysqli('localhost', 'root', '', 'pos_system');
    
    if ($conn->connect_error) {
        throw new Exception('Database connection failed');
    }
    
    // Get basic stats with error handling
    $totalSales = 0;
    $totalRevenue = 0.0;
    $avgSale = 0.0;
    $totalProducts = 0;
    
    $result = $conn->query("SELECT COUNT(*) as count, COALESCE(SUM(total_amount), 0) as revenue FROM sales");
    if ($result) {
        $row = $result->fetch_assoc();
        $totalSales = intval($row['count']);
        $totalRevenue = floatval($row['revenue']);
        $avgSale = $totalSales > 0 ? $totalRevenue / $totalSales : 0;
    }
    
    $result = $conn->query("SELECT COALESCE(SUM(quantity), 0) as total FROM sale_items");
    if ($result) {
        $row = $result->fetch_assoc();
        $totalProducts = intval($row['total']);
    }
    
    // Sales trend - simple version
    $salesTrend = ['labels' => [], 'data' => []];
    $result = $conn->query("SELECT DATE(created_at) as date, SUM(total_amount) as revenue FROM sales GROUP BY DATE(created_at) ORDER BY date DESC LIMIT 7");
    
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $salesTrend['labels'][] = date('M d', strtotime($row['date']));
            $salesTrend['data'][] = floatval($row['revenue']);
        }
        // Reverse to show oldest first
        $salesTrend['labels'] = array_reverse($salesTrend['labels']);
        $salesTrend['data'] = array_reverse($salesTrend['data']);
    } else {
        $salesTrend['labels'] = ['No Data'];
        $salesTrend['data'] = [0];
    }
    
    // Payment methods
    $paymentMethods = ['labels' => [], 'data' => []];
    $result = $conn->query("SELECT payment_method, SUM(total_amount) as total FROM sales GROUP BY payment_method");
    
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $paymentMethods['labels'][] = ucfirst($row['payment_method']);
            $paymentMethods['data'][] = floatval($row['total']);
        }
    } else {
        $paymentMethods['labels'] = ['No Sales'];
        $paymentMethods['data'] = [0];
    }
    
    // Top products
    $topProducts = [];
    $result = $conn->query("
        SELECT p.id, p.name, p.category, p.stock, 
               SUM(si.quantity) as quantity, 
               SUM(si.subtotal) as revenue
        FROM sale_items si
        JOIN products p ON si.product_id = p.id
        GROUP BY p.id
        ORDER BY quantity DESC
        LIMIT 10
    ");
    
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $topProducts[] = [
                'id' => intval($row['id']),
                'name' => $row['name'],
                'category' => $row['category'],
                'stock' => intval($row['stock']),
                'quantity' => intval($row['quantity']),
                'revenue' => floatval($row['revenue'])
            ];
        }
    }
    
    // Categories
    $categories = ['labels' => [], 'data' => []];
    $result = $conn->query("
        SELECT p.category, SUM(si.subtotal) as revenue
        FROM sale_items si
        JOIN products p ON si.product_id = p.id
        GROUP BY p.category
    ");
    
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $categories['labels'][] = $row['category'] ?: 'General';
            $categories['data'][] = floatval($row['revenue']);
        }
    } else {
        $categories['labels'] = ['No Sales'];
        $categories['data'] = [0];
    }
    
    // Hourly sales
    $hourlySales = ['labels' => [], 'data' => []];
    $hourlyData = array_fill(0, 24, 0);
    
    $result = $conn->query("SELECT HOUR(created_at) as hour, COUNT(*) as count FROM sales GROUP BY HOUR(created_at)");
    
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $hourlyData[intval($row['hour'])] = intval($row['count']);
        }
    }
    
    for ($i = 0; $i < 24; $i++) {
        $hourlySales['labels'][] = ($i % 12 == 0 ? 12 : $i % 12) . ($i < 12 ? 'AM' : 'PM');
        $hourlySales['data'][] = $hourlyData[$i];
    }
    
    // Send success response
    echo json_encode([
        'success' => true,
        'data' => [
            'stats' => [
                'totalSales' => $totalSales,
                'totalRevenue' => $totalRevenue,
                'avgSale' => $avgSale,
                'totalProducts' => $totalProducts
            ],
            'salesTrend' => $salesTrend,
            'paymentMethods' => $paymentMethods,
            'topProducts' => $topProducts,
            'categories' => $categories,
            'hourlySales' => $hourlySales
        ]
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>
