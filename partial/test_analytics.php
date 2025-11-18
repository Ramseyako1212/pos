<!DOCTYPE html>
<html>
<head>
    <title>Analytics API Test</title>
    <style>
        body { font-family: Arial; padding: 20px; }
        .result { 
            background: #f5f5f5; 
            padding: 15px; 
            border-radius: 5px; 
            margin: 20px 0;
            white-space: pre-wrap;
            font-family: monospace;
        }
        .success { background: #d5f4e6; }
        .error { background: #fadbd8; }
        button {
            background: #3498db;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            margin: 5px;
        }
    </style>
</head>
<body>
    <h1>Analytics API Test</h1>
    
    <button onclick="testAPI('week')">Test This Week</button>
    <button onclick="testAPI('all')">Test All Time</button>
    <button onclick="testDirect()">Test Direct PHP</button>
    
    <div id="result" class="result">Click a button to test...</div>

    <script>
        async function testAPI(period) {
            const result = document.getElementById('result');
            result.textContent = 'Loading...';
            result.className = 'result';

            try {
                const response = await fetch(`analytics_api.php?period=${period}`);
                const text = await response.text();
                
                result.textContent = 'Status: ' + response.status + '\n\n';
                result.textContent += 'Raw Response:\n' + text + '\n\n';
                
                try {
                    const data = JSON.parse(text);
                    result.textContent += 'Parsed JSON:\n' + JSON.stringify(data, null, 2);
                    
                    if (data.success) {
                        result.className = 'result success';
                    } else {
                        result.className = 'result error';
                    }
                } catch (e) {
                    result.className = 'result error';
                    result.textContent += '\n\nJSON Parse Error: ' + e.message;
                }
            } catch (error) {
                result.className = 'result error';
                result.textContent = 'Error: ' + error.message;
            }
        }

        function testDirect() {
            window.open('analytics_api.php?period=all', '_blank');
        }
    </script>

    <hr>
    <h2>Quick Database Check</h2>
    <?php
    require_once 'config.php';
    
    // Check if sales exist
    $salesCount = $conn->query("SELECT COUNT(*) as count FROM sales")->fetch_assoc()['count'];
    echo "<p><strong>Total Sales in Database:</strong> " . $salesCount . "</p>";
    
    if ($salesCount == 0) {
        echo "<p style='color: red;'>⚠️ No sales data found! Make some test sales first.</p>";
        echo "<p><a href='index.php' style='color: blue;'>Go to Cashier</a> to create test sales</p>";
    } else {
        echo "<p style='color: green;'>✅ Sales data exists. Analytics should work!</p>";
        
        // Show sample sale
        $sale = $conn->query("SELECT * FROM sales ORDER BY created_at DESC LIMIT 1")->fetch_assoc();
        echo "<p><strong>Latest Sale:</strong> ID #" . $sale['id'] . " - $" . $sale['total_amount'] . " - " . $sale['created_at'] . "</p>";
    }
    
    // Check products
    $productsCount = $conn->query("SELECT COUNT(*) as count FROM products")->fetch_assoc()['count'];
    echo "<p><strong>Total Products:</strong> " . $productsCount . "</p>";
    ?>
</body>
</html>
