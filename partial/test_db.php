<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h2>Database Connection Test</h2>";

// Test 1: Check if we can connect
echo "<h3>Test 1: Database Connection</h3>";
$conn = new mysqli('localhost', 'root', '', 'pos_system');

if ($conn->connect_error) {
    echo "❌ Connection failed: " . $conn->connect_error . "<br>";
    echo "<p><strong>Fix:</strong> Make sure MySQL is running in XAMPP Control Panel</p>";
} else {
    echo "✅ Connected successfully to database 'pos_system'<br>";
}

// Test 2: Check if tables exist
echo "<h3>Test 2: Check Tables</h3>";
$tables = ['products', 'sales', 'sale_items', 'users'];
foreach ($tables as $table) {
    $result = $conn->query("SHOW TABLES LIKE '$table'");
    if ($result && $result->num_rows > 0) {
        echo "✅ Table '$table' exists<br>";
    } else {
        echo "❌ Table '$table' NOT found<br>";
    }
}

// Test 3: Count products
echo "<h3>Test 3: Products Count</h3>";
$result = $conn->query("SELECT COUNT(*) as count FROM products");
if ($result) {
    $row = $result->fetch_assoc();
    echo "✅ Products table has " . $row['count'] . " products<br>";
} else {
    echo "❌ Error counting products: " . $conn->error . "<br>";
}

// Test 4: Test inserting a product
echo "<h3>Test 4: Insert Test Product</h3>";
$test_barcode = 'TEST-' . time();
$sql = "INSERT INTO products (name, price, stock, category, barcode) VALUES ('Test Product', 9.99, 10, 'Test', ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $test_barcode);

if ($stmt->execute()) {
    echo "✅ Successfully inserted test product (ID: " . $conn->insert_id . ")<br>";
    
    // Delete the test product
    $conn->query("DELETE FROM products WHERE barcode = '$test_barcode'");
    echo "✅ Test product cleaned up<br>";
} else {
    echo "❌ Error inserting test product: " . $conn->error . "<br>";
}

echo "<h3>Conclusion</h3>";
echo "<p>If all tests pass, the database is working correctly.</p>";
echo "<p>If not, please import database.sql from phpMyAdmin</p>";

$conn->close();
?>
