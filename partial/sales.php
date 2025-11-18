<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🌌 Sales History - POS System</title>
    <link rel="stylesheet" href="galactic-theme.css">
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
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 20px;
        }

        .summary-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .card {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .card h3 {
            color: #7f8c8d;
            font-size: 14px;
            margin-bottom: 10px;
            text-transform: uppercase;
        }

        .card .value {
            font-size: 32px;
            font-weight: bold;
            color: #2c3e50;
        }

        .card.success .value {
            color: #27ae60;
        }

        .sales-table {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            overflow: hidden;
        }

        .table-header {
            padding: 20px;
            border-bottom: 1px solid #ecf0f1;
        }

        .table-header h2 {
            color: #2c3e50;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead {
            background: #34495e;
            color: white;
        }

        th {
            padding: 15px;
            text-align: left;
            font-weight: 600;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid #ecf0f1;
        }

        tbody tr:hover {
            background: #f8f9fa;
        }

        .badge {
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .badge-cash {
            background: #d5f4e6;
            color: #27ae60;
        }

        .badge-card {
            background: #dae8fc;
            color: #3498db;
        }

        .view-details-btn {
            background: #3498db;
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 12px;
        }

        .view-details-btn:hover {
            background: #2980b9;
        }

        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 1000;
        }

        .modal-content {
            background: white;
            max-width: 600px;
            margin: 50px auto;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.2);
            max-height: 80vh;
            overflow-y: auto;
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid #ecf0f1;
        }

        .modal-header h2 {
            color: #2c3e50;
        }

        .close-btn {
            background: none;
            border: none;
            font-size: 24px;
            cursor: pointer;
            color: #7f8c8d;
        }

        .close-btn:hover {
            color: #2c3e50;
        }

        .detail-row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #ecf0f1;
        }

        .detail-row label {
            font-weight: bold;
            color: #7f8c8d;
        }

        .items-list {
            margin-top: 20px;
        }

        .items-list h3 {
            margin-bottom: 15px;
            color: #2c3e50;
        }

        .item-row {
            display: flex;
            justify-content: space-between;
            padding: 10px;
            background: #f8f9fa;
            margin-bottom: 5px;
            border-radius: 4px;
        }

        .total-section {
            margin-top: 20px;
            padding-top: 15px;
            border-top: 2px solid #2c3e50;
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            font-size: 20px;
            font-weight: bold;
            color: #27ae60;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>📊 Sales History</h1>
        <div class="nav-links">
            <a href="index.php">Cashier</a>
            <a href="products.php">Products</a>
            <a href="sales.php">Sales History</a>
            <a href="analytics.php">Analytics</a>
        </div>
    </div>

    <div class="container">
        <div class="summary-cards">
            <div class="card">
                <h3>Total Sales</h3>
                <div class="value" id="totalSales">0</div>
            </div>
            <div class="card success">
                <h3>Total Revenue</h3>
                <div class="value" id="totalRevenue">$0.00</div>
            </div>
            <div class="card">
                <h3>Average Sale</h3>
                <div class="value" id="avgSale">$0.00</div>
            </div>
        </div>

        <div class="sales-table">
            <div class="table-header">
                <h2>Recent Sales</h2>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>Sale ID</th>
                        <th>Date & Time</th>
                        <th>Customer</th>
                        <th>Items</th>
                        <th>Total</th>
                        <th>Payment</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody id="salesTable">
                    <!-- Sales will be loaded here -->
                </tbody>
            </table>
        </div>
    </div>

    <!-- Sale Details Modal -->
    <div id="detailsModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Sale Details</h2>
                <button class="close-btn" onclick="closeModal()">&times;</button>
            </div>
            <div id="saleDetails">
                <!-- Details will be loaded here -->
            </div>
        </div>
    </div>

    <script>
        let sales = [];

        // Load sales
        async function loadSales() {
            try {
                const response = await fetch('api.php?action=get_sales&limit=100');
                const data = await response.json();
                if (data.success) {
                    sales = data.data;
                    displaySales(sales);
                    updateSummary();
                }
            } catch (error) {
                console.error('Error loading sales:', error);
            }
        }

        // Display sales
        function displaySales(salesToDisplay) {
            const tbody = document.getElementById('salesTable');
            tbody.innerHTML = '';

            salesToDisplay.forEach(sale => {
                const date = new Date(sale.created_at);
                const formattedDate = date.toLocaleDateString() + ' ' + date.toLocaleTimeString();
                const paymentBadge = sale.payment_method === 'cash' ? 'badge-cash' : 'badge-card';
                
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>#${sale.id}</td>
                    <td>${formattedDate}</td>
                    <td>${sale.customer_name || '-'}</td>
                    <td>${sale.items_count}</td>
                    <td>$${parseFloat(sale.total_amount).toFixed(2)}</td>
                    <td><span class="badge ${paymentBadge}">${sale.payment_method}</span></td>
                    <td><button class="view-details-btn" onclick="viewDetails(${sale.id})">View</button></td>
                `;
                tbody.appendChild(row);
            });
        }

        // Update summary
        function updateSummary() {
            const totalSales = sales.length;
            const totalRevenue = sales.reduce((sum, sale) => sum + parseFloat(sale.total_amount), 0);
            const avgSale = totalSales > 0 ? totalRevenue / totalSales : 0;

            document.getElementById('totalSales').textContent = totalSales;
            document.getElementById('totalRevenue').textContent = '$' + totalRevenue.toFixed(2);
            document.getElementById('avgSale').textContent = '$' + avgSale.toFixed(2);
        }

        // View sale details
        async function viewDetails(saleId) {
            try {
                // Fetch sale items
                const response = await fetch(`get_sale_details.php?id=${saleId}`);
                const data = await response.json();
                
                if (data.success) {
                    const sale = data.data.sale;
                    const items = data.data.items;
                    
                    const date = new Date(sale.created_at);
                    const formattedDate = date.toLocaleDateString() + ' ' + date.toLocaleTimeString();
                    
                    let itemsHtml = '';
                    items.forEach(item => {
                        itemsHtml += `
                            <div class="item-row">
                                <div>
                                    <strong>${item.product_name}</strong><br>
                                    <small>$${parseFloat(item.price).toFixed(2)} × ${item.quantity}</small>
                                </div>
                                <div>$${parseFloat(item.subtotal).toFixed(2)}</div>
                            </div>
                        `;
                    });

                    document.getElementById('saleDetails').innerHTML = `
                        <div class="detail-row">
                            <label>Sale ID:</label>
                            <span>#${sale.id}</span>
                        </div>
                        <div class="detail-row">
                            <label>Date:</label>
                            <span>${formattedDate}</span>
                        </div>
                        <div class="detail-row">
                            <label>Customer:</label>
                            <span>${sale.customer_name || 'Walk-in Customer'}</span>
                        </div>
                        <div class="detail-row">
                            <label>Payment Method:</label>
                            <span>${sale.payment_method.toUpperCase()}</span>
                        </div>
                        
                        <div class="items-list">
                            <h3>Items Purchased</h3>
                            ${itemsHtml}
                        </div>

                        <div class="total-section">
                            <div class="total-row">
                                <span>Total:</span>
                                <span>$${parseFloat(sale.total_amount).toFixed(2)}</span>
                            </div>
                        </div>
                    `;

                    document.getElementById('detailsModal').style.display = 'block';
                } else {
                    alert('Error loading sale details');
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Error loading sale details');
            }
        }

        // Close modal
        function closeModal() {
            document.getElementById('detailsModal').style.display = 'none';
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            const modal = document.getElementById('detailsModal');
            if (event.target == modal) {
                closeModal();
            }
        }

        // Initialize
        loadSales();
    </script>
</body>
</html>
