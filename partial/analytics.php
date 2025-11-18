<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🌌 Analytics Dashboard - POS System</title>
    <link rel="stylesheet" href="galactic-theme.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f5f5;
        }

        .header {
            background: #2c3e50;
            color: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        .header h1 {
            font-size: 24px;
        }

        .nav-links {
            display: flex;
            gap: 20px;
        }

        .nav-links a {
            color: white;
            text-decoration: none;
            padding: 8px 16px;
            border-radius: 4px;
            transition: background 0.3s;
        }

        .nav-links a:hover {
            background: #34495e;
        }

        .container {
            max-width: 1400px;
            margin: 30px auto;
            padding: 0 20px;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            text-align: center;
        }

        .stat-card h3 {
            color: #7f8c8d;
            font-size: 14px;
            text-transform: uppercase;
            margin-bottom: 10px;
        }

        .stat-card .value {
            font-size: 36px;
            font-weight: bold;
            color: #2c3e50;
        }

        .stat-card.success .value {
            color: #27ae60;
        }

        .stat-card.primary .value {
            color: #3498db;
        }

        .stat-card.warning .value {
            color: #f39c12;
        }

        .stat-card .subtext {
            font-size: 12px;
            color: #95a5a6;
            margin-top: 5px;
        }

        .charts-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(500px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .chart-card {
            background: white;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .chart-card h2 {
            color: #2c3e50;
            margin-bottom: 20px;
            font-size: 18px;
        }

        .chart-container {
            position: relative;
            height: 300px;
        }

        .full-width {
            grid-column: 1 / -1;
        }

        .table-card {
            background: white;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }

        .table-card h2 {
            color: #2c3e50;
            margin-bottom: 20px;
            font-size: 18px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead {
            background: #34495e;
            color: white;
        }

        th, td {
            padding: 12px;
            text-align: left;
        }

        tbody tr {
            border-bottom: 1px solid #ecf0f1;
        }

        tbody tr:hover {
            background: #f8f9fa;
        }

        .badge {
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 11px;
            font-weight: bold;
        }

        .badge-low {
            background: #fadbd8;
            color: #e74c3c;
        }

        .badge-medium {
            background: #fef5e7;
            color: #f39c12;
        }

        .badge-high {
            background: #d5f4e6;
            color: #27ae60;
        }

        .date-filter {
            display: flex;
            gap: 15px;
            margin-bottom: 20px;
            align-items: center;
        }

        .date-filter select {
            padding: 10px;
            border: 2px solid #ddd;
            border-radius: 6px;
            font-size: 14px;
        }

        .date-filter select:focus {
            outline: none;
            border-color: #3498db;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>📊 Analytics Dashboard</h1>
        <div class="nav-links">
            <a href="index.php">Cashier</a>
            <a href="products.php">Products</a>
            <a href="sales.php">Sales History</a>
            <a href="analytics.php">Analytics</a>
        </div>
    </div>

    <div class="container">
        <div class="date-filter">
            <label><strong>Period:</strong></label>
            <select id="periodFilter" onchange="loadAnalytics()">
                <option value="today">Today</option>
                <option value="week" selected>This Week</option>
                <option value="month">This Month</option>
                <option value="all">All Time</option>
            </select>
        </div>

        <!-- Stats Cards -->
        <div class="stats-grid">
            <div class="stat-card success">
                <h3>Total Revenue</h3>
                <div class="value" id="totalRevenue">$0.00</div>
                <div class="subtext">All time sales</div>
            </div>
            <div class="stat-card primary">
                <h3>Total Sales</h3>
                <div class="value" id="totalSales">0</div>
                <div class="subtext">Transactions</div>
            </div>
            <div class="stat-card">
                <h3>Average Sale</h3>
                <div class="value" id="avgSale">$0.00</div>
                <div class="subtext">Per transaction</div>
            </div>
            <div class="stat-card warning">
                <h3>Products Sold</h3>
                <div class="value" id="totalProducts">0</div>
                <div class="subtext">Items sold</div>
            </div>
        </div>

        <!-- Charts -->
        <div class="charts-grid">
            <div class="chart-card">
                <h2>📈 Sales Trend</h2>
                <div class="chart-container">
                    <canvas id="salesChart"></canvas>
                </div>
            </div>

            <div class="chart-card">
                <h2>💳 Payment Methods</h2>
                <div class="chart-container">
                    <canvas id="paymentChart"></canvas>
                </div>
            </div>

            <div class="chart-card full-width">
                <h2>🏆 Top Selling Products</h2>
                <div class="chart-container">
                    <canvas id="productsChart"></canvas>
                </div>
            </div>

            <div class="chart-card">
                <h2>📦 Category Sales</h2>
                <div class="chart-container">
                    <canvas id="categoryChart"></canvas>
                </div>
            </div>

            <div class="chart-card">
                <h2>⏰ Sales by Hour</h2>
                <div class="chart-container">
                    <canvas id="hourlyChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Top Products Table -->
        <div class="table-card">
            <h2>🔥 Best Performing Products</h2>
            <table>
                <thead>
                    <tr>
                        <th>Rank</th>
                        <th>Product</th>
                        <th>Category</th>
                        <th>Qty Sold</th>
                        <th>Revenue</th>
                        <th>Stock Status</th>
                    </tr>
                </thead>
                <tbody id="topProductsTable">
                    <!-- Will be populated by JavaScript -->
                </tbody>
            </table>
        </div>
    </div>

    <script>
        let salesChart, paymentChart, productsChart, categoryChart, hourlyChart;

        async function loadAnalytics() {
            const period = document.getElementById('periodFilter').value;
            
            try {
                // Use simple API
                const response = await fetch(`analytics_api_simple.php`);
                
                if (!response.ok) {
                    throw new Error('Server error: ' + response.status);
                }
                
                const text = await response.text();
                console.log('API Response:', text);
                
                const data = JSON.parse(text);
                
                if (data.success) {
                    updateStats(data.data.stats);
                    updateCharts(data.data);
                    updateTopProductsTable(data.data.topProducts);
                } else {
                    console.error('API returned error:', data);
                    alert('Error loading analytics: ' + (data.message || 'Unknown error'));
                }
            } catch (error) {
                console.error('Error loading analytics:', error);
                alert('Failed to load analytics. Please check:\n1. Apache and MySQL are running\n2. Database is imported\n3. Browser console for details');
            }
        }

        function updateStats(stats) {
            document.getElementById('totalRevenue').textContent = '$' + stats.totalRevenue.toFixed(2);
            document.getElementById('totalSales').textContent = stats.totalSales;
            document.getElementById('avgSale').textContent = '$' + stats.avgSale.toFixed(2);
            document.getElementById('totalProducts').textContent = stats.totalProducts;
        }

        function updateCharts(data) {
            // Sales Trend Chart
            if (salesChart) salesChart.destroy();
            const salesCtx = document.getElementById('salesChart').getContext('2d');
            salesChart = new Chart(salesCtx, {
                type: 'line',
                data: {
                    labels: data.salesTrend.labels,
                    datasets: [{
                        label: 'Sales',
                        data: data.salesTrend.data,
                        borderColor: '#3498db',
                        backgroundColor: 'rgba(52, 152, 219, 0.1)',
                        tension: 0.4,
                        fill: true
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false }
                    }
                }
            });

            // Payment Methods Chart
            if (paymentChart) paymentChart.destroy();
            const paymentCtx = document.getElementById('paymentChart').getContext('2d');
            paymentChart = new Chart(paymentCtx, {
                type: 'doughnut',
                data: {
                    labels: data.paymentMethods.labels,
                    datasets: [{
                        data: data.paymentMethods.data,
                        backgroundColor: ['#27ae60', '#3498db', '#f39c12']
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false
                }
            });

            // Top Products Chart
            if (productsChart) productsChart.destroy();
            const productsCtx = document.getElementById('productsChart').getContext('2d');
            productsChart = new Chart(productsCtx, {
                type: 'bar',
                data: {
                    labels: data.topProducts.map(p => p.name),
                    datasets: [{
                        label: 'Quantity Sold',
                        data: data.topProducts.map(p => p.quantity),
                        backgroundColor: '#3498db'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false }
                    }
                }
            });

            // Category Chart
            if (categoryChart) categoryChart.destroy();
            const categoryCtx = document.getElementById('categoryChart').getContext('2d');
            categoryChart = new Chart(categoryCtx, {
                type: 'pie',
                data: {
                    labels: data.categories.labels,
                    datasets: [{
                        data: data.categories.data,
                        backgroundColor: [
                            '#3498db', '#27ae60', '#f39c12', 
                            '#e74c3c', '#9b59b6', '#1abc9c'
                        ]
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false
                }
            });

            // Hourly Sales Chart
            if (hourlyChart) hourlyChart.destroy();
            const hourlyCtx = document.getElementById('hourlyChart').getContext('2d');
            hourlyChart = new Chart(hourlyCtx, {
                type: 'bar',
                data: {
                    labels: data.hourlySales.labels,
                    datasets: [{
                        label: 'Sales',
                        data: data.hourlySales.data,
                        backgroundColor: '#27ae60'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false }
                    }
                }
            });
        }

        function updateTopProductsTable(products) {
            const tbody = document.getElementById('topProductsTable');
            tbody.innerHTML = '';

            if (!products || products.length === 0) {
                tbody.innerHTML = '<tr><td colspan="6" style="text-align: center; padding: 40px; color: #95a5a6;">No sales data available yet. Make some sales to see analytics!</td></tr>';
                return;
            }

            products.forEach((product, index) => {
                const stockBadge = product.stock < 10 ? 'badge-low' : 
                                 product.stock < 30 ? 'badge-medium' : 'badge-high';
                const stockText = product.stock < 10 ? 'Low Stock' : 
                                product.stock < 30 ? 'Medium' : 'In Stock';
                
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td><strong>#${index + 1}</strong></td>
                    <td>${product.name}</td>
                    <td>${product.category}</td>
                    <td><strong>${product.quantity}</strong></td>
                    <td><strong>$${parseFloat(product.revenue).toFixed(2)}</strong></td>
                    <td><span class="badge ${stockBadge}">${stockText} (${product.stock})</span></td>
                `;
                tbody.appendChild(row);
            });
        }

        // Initialize
        loadAnalytics();
    </script>
</body>
</html>
