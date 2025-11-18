<?php
// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Allow CORS
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE');
header('Access-Control-Allow-Headers: Content-Type');

require_once 'config.php';

header('Content-Type: application/json');

$action = isset($_GET['action']) ? $_GET['action'] : '';

switch ($action) {
    case 'get_products':
        getProducts();
        break;
    
    case 'create_sale':
        createSale();
        break;
    
    case 'get_sales':
        getSales();
        break;
    
    case 'add_product':
        addProduct();
        break;
    
    case 'update_product':
        updateProduct();
        break;
    
    case 'delete_product':
        deleteProduct();
        break;
    
    default:
        json_response(false, 'Invalid action');
}

function getProducts() {
    global $conn;
    
    $sql = "SELECT * FROM products ORDER BY name ASC";
    $result = $conn->query($sql);
    
    $products = [];
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $products[] = $row;
        }
    }
    
    json_response(true, 'Products retrieved successfully', $products);
}

function createSale() {
    global $conn;
    
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!isset($input['items']) || empty($input['items'])) {
        json_response(false, 'No items in cart');
    }
    
    $total = $input['total'];
    $payment_method = clean_input($input['payment_method']);
    $customer_name = isset($input['customer_name']) ? clean_input($input['customer_name']) : '';
    
    // Start transaction
    $conn->begin_transaction();
    
    try {
        // Insert sale
        $sql = "INSERT INTO sales (total_amount, payment_method, customer_name) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("dss", $total, $payment_method, $customer_name);
        $stmt->execute();
        $sale_id = $conn->insert_id;
        
        // Insert sale items and update stock
        foreach ($input['items'] as $item) {
            $product_id = $item['id'];
            $quantity = $item['quantity'];
            $price = $item['price'];
            $subtotal = $price * $quantity;
            
            // Check stock
            $check_sql = "SELECT stock FROM products WHERE id = ?";
            $check_stmt = $conn->prepare($check_sql);
            $check_stmt->bind_param("i", $product_id);
            $check_stmt->execute();
            $result = $check_stmt->get_result();
            $product = $result->fetch_assoc();
            
            if ($product['stock'] < $quantity) {
                throw new Exception("Insufficient stock for product ID: " . $product_id);
            }
            
            // Insert sale item
            $sql = "INSERT INTO sale_items (sale_id, product_id, quantity, price, subtotal) VALUES (?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("iiidd", $sale_id, $product_id, $quantity, $price, $subtotal);
            $stmt->execute();
            
            // Update product stock
            $sql = "UPDATE products SET stock = stock - ? WHERE id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ii", $quantity, $product_id);
            $stmt->execute();
        }
        
        $conn->commit();
        json_response(true, 'Sale completed successfully', ['sale_id' => $sale_id]);
        
    } catch (Exception $e) {
        $conn->rollback();
        json_response(false, 'Error: ' . $e->getMessage());
    }
}

function getSales() {
    global $conn;
    
    $limit = isset($_GET['limit']) ? intval($_GET['limit']) : 50;
    
    $sql = "SELECT s.*, 
            (SELECT COUNT(*) FROM sale_items WHERE sale_id = s.id) as items_count
            FROM sales s 
            ORDER BY s.created_at DESC 
            LIMIT ?";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $limit);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $sales = [];
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $sales[] = $row;
        }
    }
    
    json_response(true, 'Sales retrieved successfully', $sales);
}

function addProduct() {
    global $conn;
    
    // Get raw input
    $raw_input = file_get_contents('php://input');
    
    // Log what we received (for debugging)
    error_log("Received data: " . $raw_input);
    
    $input = json_decode($raw_input, true);
    
    if (json_last_error() !== JSON_ERROR_NONE) {
        json_response(false, 'Invalid JSON: ' . json_last_error_msg());
    }
    
    if (!$input) {
        json_response(false, 'No data received');
    }
    
    // Validate required fields
    if (empty($input['name'])) {
        json_response(false, 'Product name is required');
    }
    
    if (!isset($input['price']) || $input['price'] < 0) {
        json_response(false, 'Valid price is required');
    }
    
    if (!isset($input['stock']) || $input['stock'] < 0) {
        json_response(false, 'Valid stock is required');
    }
    
    $name = clean_input($input['name']);
    $price = floatval($input['price']);
    $stock = intval($input['stock']);
    $category = isset($input['category']) ? clean_input($input['category']) : 'General';
    $barcode = isset($input['barcode']) && !empty($input['barcode']) ? clean_input($input['barcode']) : 'AUTO-' . time() . rand(100, 999);
    
    // Check for duplicate barcode
    $check_sql = "SELECT id FROM products WHERE barcode = ?";
    $check_stmt = $conn->prepare($check_sql);
    if (!$check_stmt) {
        json_response(false, 'Database error: ' . $conn->error);
    }
    
    $check_stmt->bind_param("s", $barcode);
    $check_stmt->execute();
    $result = $check_stmt->get_result();
    
    if ($result->num_rows > 0) {
        // Generate new barcode if duplicate
        $barcode = 'AUTO-' . time() . rand(100, 999);
    }
    
    // Insert product
    $sql = "INSERT INTO products (name, price, stock, category, barcode) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    
    if (!$stmt) {
        json_response(false, 'Database prepare error: ' . $conn->error);
    }
    
    $stmt->bind_param("sdiss", $name, $price, $stock, $category, $barcode);
    
    if ($stmt->execute()) {
        json_response(true, 'Product added successfully', ['id' => $conn->insert_id, 'barcode' => $barcode]);
    } else {
        json_response(false, 'Database error: ' . $stmt->error);
    }
}

function updateProduct() {
    global $conn;
    
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input) {
        json_response(false, 'Invalid JSON data');
    }
    
    if (!isset($input['id'])) {
        json_response(false, 'Product ID is required');
    }
    
    $id = intval($input['id']);
    $name = clean_input($input['name']);
    $price = floatval($input['price']);
    $stock = intval($input['stock']);
    $category = isset($input['category']) ? clean_input($input['category']) : '';
    $barcode = isset($input['barcode']) ? clean_input($input['barcode']) : '';
    
    // Check for duplicate barcode (excluding current product)
    if (!empty($barcode)) {
        $check_sql = "SELECT id FROM products WHERE barcode = ? AND id != ?";
        $check_stmt = $conn->prepare($check_sql);
        $check_stmt->bind_param("si", $barcode, $id);
        $check_stmt->execute();
        $result = $check_stmt->get_result();
        if ($result->num_rows > 0) {
            json_response(false, 'Barcode already exists. Please use a unique barcode.');
        }
    }
    
    $sql = "UPDATE products SET name = ?, price = ?, stock = ?, category = ?, barcode = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sdissi", $name, $price, $stock, $category, $barcode, $id);
    
    if ($stmt->execute()) {
        json_response(true, 'Product updated successfully');
    } else {
        if ($conn->errno == 1062) {
            json_response(false, 'Duplicate barcode. Please use a unique barcode.');
        } else {
            json_response(false, 'Error updating product: ' . $conn->error);
        }
    }
}

function deleteProduct() {
    global $conn;
    
    $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
    
    if ($id <= 0) {
        json_response(false, 'Invalid product ID');
    }
    
    $sql = "DELETE FROM products WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        json_response(true, 'Product deleted successfully');
    } else {
        json_response(false, 'Error deleting product: ' . $conn->error);
    }
}
?>
