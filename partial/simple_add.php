<!DOCTYPE html>
<html>
<head>
    <title>Simple Product Add Test</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 600px;
            margin: 50px auto;
            padding: 20px;
        }
        .form-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        input {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        button {
            background: #27ae60;
            color: white;
            padding: 12px 24px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            width: 100%;
        }
        button:hover {
            background: #229954;
        }
        .message {
            padding: 15px;
            margin: 20px 0;
            border-radius: 4px;
        }
        .success {
            background: #d5f4e6;
            color: #27ae60;
            border: 1px solid #27ae60;
        }
        .error {
            background: #fadbd8;
            color: #e74c3c;
            border: 1px solid #e74c3c;
        }
    </style>
</head>
<body>
    <h1>Simple Product Add (No JavaScript)</h1>
    <p>This uses a simple HTML form to test if the backend works.</p>

    <?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        require_once 'config.php';
        
        $name = clean_input($_POST['name']);
        $price = floatval($_POST['price']);
        $stock = intval($_POST['stock']);
        $category = clean_input($_POST['category']);
        $barcode = !empty($_POST['barcode']) ? clean_input($_POST['barcode']) : 'AUTO-' . time();
        
        $sql = "INSERT INTO products (name, price, stock, category, barcode) VALUES (?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sdiss", $name, $price, $stock, $category, $barcode);
        
        if ($stmt->execute()) {
            echo '<div class="message success">✅ Product added successfully! ID: ' . $conn->insert_id . '</div>';
            echo '<p><a href="products.php">Go to Products Page</a></p>';
        } else {
            echo '<div class="message error">❌ Error: ' . $stmt->error . '</div>';
        }
    }
    ?>

    <form method="POST">
        <div class="form-group">
            <label>Product Name *</label>
            <input type="text" name="name" required>
        </div>

        <div class="form-group">
            <label>Barcode (leave empty for auto-generate)</label>
            <input type="text" name="barcode">
        </div>

        <div class="form-group">
            <label>Category *</label>
            <input type="text" name="category" required>
        </div>

        <div class="form-group">
            <label>Price ($) *</label>
            <input type="number" name="price" step="0.01" min="0" required>
        </div>

        <div class="form-group">
            <label>Stock *</label>
            <input type="number" name="stock" min="0" required>
        </div>

        <button type="submit">Add Product (Direct PHP)</button>
    </form>

    <hr>
    <h3>Existing Products:</h3>
    <?php
    require_once 'config.php';
    $result = $conn->query("SELECT * FROM products ORDER BY id DESC LIMIT 10");
    
    if ($result && $result->num_rows > 0) {
        echo '<table border="1" cellpadding="10" style="width:100%; border-collapse: collapse;">';
        echo '<tr><th>ID</th><th>Name</th><th>Price</th><th>Stock</th><th>Category</th></tr>';
        while ($row = $result->fetch_assoc()) {
            echo '<tr>';
            echo '<td>' . $row['id'] . '</td>';
            echo '<td>' . $row['name'] . '</td>';
            echo '<td>$' . number_format($row['price'], 2) . '</td>';
            echo '<td>' . $row['stock'] . '</td>';
            echo '<td>' . $row['category'] . '</td>';
            echo '</tr>';
        }
        echo '</table>';
    } else {
        echo '<p>No products found. The database might not be set up correctly.</p>';
        echo '<p><strong>Please import database.sql from phpMyAdmin!</strong></p>';
    }
    ?>
</body>
</html>
